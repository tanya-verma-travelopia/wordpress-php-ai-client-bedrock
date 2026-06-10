# PHP AI Client AWS Bedrock Provider

![GitHub Actions](https://github.com/Aysnc-Labs/wordpress-php-ai-client-bedrock/actions/workflows/test.yml/badge.svg)
![Maintenance](https://img.shields.io/badge/Actively%20Maintained-yes-green.svg)

AWS Bedrock provider for the WordPress PHP AI Client framework, which ships in WordPress core as of WordPress 7.0.

This package was [originally contributed](https://github.com/WordPress/php-ai-client/pull/181) to the core PHP AI Client repository. The WordPress team is [decoupling all providers](https://github.com/WordPress/php-ai-client/pull/181#issuecomment-2915891498) into standalone packages ahead of WordPress 7.0 core integration, so this provider is maintained here as an independent Composer library.

## Requirements

- PHP 8.3+
- WordPress 7.0+ (provides the `WordPress\AiClient` framework in core)

> **Note:** Do **not** add `wordpress/php-ai-client` to your project's `composer.json` when running WordPress 7.0+. WordPress 7.0 ships the same `WordPress\AiClient` namespace in core — having both present causes a fatal class declaration conflict on boot.

## Installation

```bash
composer require aysnc/wordpress-php-ai-client-bedrock
```

## Configuration

Set the following environment variables:

| Variable | Required | Description |
|----------|----------|-------------|
| `AWS_BEDROCK_API_KEY` | Yes | Bearer token for Bedrock API authentication |
| `AWS_BEDROCK_REGION` | No | AWS region (defaults to `AWS_DEFAULT_REGION`, then `us-east-1`) |
| `AWS_DEFAULT_REGION` | No | Fallback AWS region |

## Usage

### Register the Provider

```php
use WordPress\AiClient\AiClient;
use Aysnc\WordPress\PhpAiClientBedrock\AwsBedrockProvider;

AiClient::defaultRegistry()->registerProvider( AwsBedrockProvider::class );
```

### Generate Text

```php
$text = AiClient::prompt( 'Explain quantum computing in simple terms.' )
    ->usingModel( AwsBedrockProvider::model( 'anthropic.claude-3-5-sonnet-20241022-v2:0' ) )
    ->usingMaxTokens( 1000 )
    ->generateText();

echo $text;
```

### Full Result with Metadata

```php
$result = AiClient::prompt( 'Explain quantum computing in simple terms.' )
    ->usingModel( AwsBedrockProvider::model( 'anthropic.claude-3-5-sonnet-20241022-v2:0' ) )
    ->usingMaxTokens( 1000 )
    ->generateTextResult();

echo $result->toText();
echo $result->getTokenUsage()->getTotalTokens();
```

### With Configuration

```php
$result = AiClient::prompt( 'Hello' )
    ->usingModel( AwsBedrockProvider::model( 'anthropic.claude-3-5-sonnet-20241022-v2:0' ) )
    ->usingSystemInstruction( 'You are a helpful assistant.' )
    ->usingMaxTokens( 1000 )
    ->usingTemperature( 0.7 )
    ->generateTextResult();
```

### Custom Region

Set the `AWS_BEDROCK_REGION` environment variable, or fall back to `AWS_DEFAULT_REGION`:

```bash
export AWS_BEDROCK_REGION="eu-west-1"
```
