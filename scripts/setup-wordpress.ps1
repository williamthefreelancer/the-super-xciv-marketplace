param(
    [string]$WordPressUrl = 'http://localhost:8080/'
)

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
Set-Location $root

function Write-Step {
    param([string]$Message)
    Write-Host ""
    Write-Host "==> $Message" -ForegroundColor Cyan
}

function Invoke-Docker {
    param([string[]]$Arguments)
    & docker @Arguments
    if ($LASTEXITCODE -ne 0) {
        throw "Command failed (exit $LASTEXITCODE): docker $($Arguments -join ' ')"
    }
}

function Invoke-WpCli {
    param(
        [string]$Container,
        [string[]]$Arguments,
        [switch]$SkipWooCommerce
    )
    $wpArgs = @('exec', '-u', 'root', $Container, 'wp')
    if ($SkipWooCommerce) {
        $wpArgs += '--skip-plugins=woocommerce'
    }
    $wpArgs += $Arguments
    $wpArgs += '--allow-root'
    & docker @wpArgs
    if ($LASTEXITCODE -ne 0) {
        throw "WP-CLI command failed (exit $LASTEXITCODE): wp $($Arguments -join ' ')"
    }
}

if (-not (Test-Path '.env')) {
    if (-not (Test-Path '.env.example')) {
        throw '.env.example not found. Add it to the project before running setup.'
    }
    Copy-Item '.env.example' '.env'
    Write-Step 'Created .env from .env.example'
} else {
    Write-Step '.env already exists'
}

$missingPaths = @()
foreach ($path in @(
    'wp-content/themes/the-super-ninety-four-web-app-platform',
    'wp-content/plugins/woocommerce',
    'wp-content/plugins/wp-graphql'
)) {
    if (-not (Test-Path $path)) {
        $missingPaths += $path
    }
}

$missingTheme = $missingPaths -contains 'wp-content/themes/the-super-ninety-four-web-app-platform'
if ($missingTheme) {
    throw "Missing required path: wp-content/themes/the-super-ninety-four-web-app-platform. Add the theme to the project first."
}

$missingPlugins = $missingPaths | Where-Object { $_ -ne 'wp-content/themes/the-super-ninety-four-web-app-platform' }
if ($missingPlugins.Count -gt 0) {
    Write-Host ""
    Write-Host "WARNING: Missing plugin paths - $($missingPlugins -join ', ')" -ForegroundColor Yellow
    Write-Host "WooCommerce and WPGraphQL plugins must be installed manually via WP Admin or WP-CLI after setup." -ForegroundColor Yellow
    Write-Host ""
}

Write-Step 'Starting Docker Compose services'
Invoke-Docker @('compose', 'up', '-d')

Write-Step "Waiting for WordPress at $WordPressUrl"
$ready = $false
for ($i = 0; $i -lt 60; $i++) {
    try {
        $response = Invoke-WebRequest -Uri $WordPressUrl -UseBasicParsing -TimeoutSec 5
        if ($response.StatusCode -eq 200) {
            $ready = $true
            break
        }
    } catch {
        # Not ready yet.
    }
    Start-Sleep -Seconds 2
}
if (-not $ready) {
    throw "WordPress did not return HTTP 200 at $WordPressUrl within 120 seconds."
}

$container = (docker ps --filter 'name=wordpress' --format '{{.Names}}') | Select-Object -First 1
if (-not $container) {
    throw 'WordPress container not found.'
}
Write-Host "Using container: $container"

$wpCli = docker exec $container sh -c 'command -v wp'
if ($LASTEXITCODE -ne 0 -or -not $wpCli) {
    Write-Step 'Installing WP-CLI in the WordPress container'
    Invoke-Docker @('exec', '-u', 'root', $container, 'sh', '-c', 'curl -sS https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar -o /usr/local/bin/wp && chmod +x /usr/local/bin/wp')
}

Write-Step 'Waiting for WordPress installation'
$installed = $false
for ($i = 0; $i -lt 60; $i++) {
    docker exec $container wp core is-installed --allow-root *> $null
    if ($LASTEXITCODE -eq 0) {
        $installed = $true
        break
    }
    Start-Sleep -Seconds 2
}
if (-not $installed) {
    throw 'WordPress is not installed (wp core is-installed still failing).'
}

Write-Step 'Activating the custom theme and plugins'
Invoke-WpCli -Container $container -Arguments @('theme', 'activate', 'the-super-ninety-four-web-app-platform')

if (Test-Path 'wp-content/plugins/woocommerce' -and Test-Path 'wp-content/plugins/wp-graphql') {
    Invoke-WpCli -Container $container -Arguments @('plugin', 'activate', 'woocommerce', 'wp-graphql')
} else {
    Write-Host ""
    Write-Host "Skipping plugin activation (woocommerce/wp-graphql not found locally). Activate them manually via WP Admin." -ForegroundColor Yellow
    Write-Host ""
}

$blogName = (Invoke-WpCli -Container $container -Arguments @('option', 'get', 'blogname') -SkipWooCommerce) | Out-String
$blogName = $blogName.Trim()
if ($blogName -eq '' -or $blogName -eq 'WordPress') {
    Write-Step 'Setting the blog name to Supr XCiv'
    Invoke-WpCli -Container $container -Arguments @('option', 'update', 'blogname', 'Supr XCiv') -SkipWooCommerce
}

Write-Step 'Verifying active theme and plugins'
Invoke-WpCli -Container $container -Arguments @('theme', 'list', '--status=active', '--field=name') -SkipWooCommerce
Invoke-WpCli -Container $container -Arguments @('plugin', 'list', '--status=active', '--fields=name,version') -SkipWooCommerce

Write-Step ''
Write-Host "WordPress is ready: $WordPressUrl" -ForegroundColor Green