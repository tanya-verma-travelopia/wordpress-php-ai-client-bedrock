# PHP AI Client Bedrock

AWS Bedrock provider for the [WordPress PHP AI Client](https://github.com/WordPress/php-ai-client) SDK.

## Requirements

- PHP 8.3+
- [wordpress/php-ai-client](https://github.com/WordPress/php-ai-client) ^0.4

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

AiClient::defaultRegistry()->registerProvider(AwsBedrockProvider::class);
```

### Generate Text

```php
$result = AiClient::prompt('Explain quantum computing in simple terms.')
    ->usingProvider('aws-bedrock')
    ->usingModel('anthropic.claude-3-5-sonnet-20241022-v2:0')
    ->generateTextResult();

echo $result->getCandidates()[0]->getMessage()->getParts()[0]->getText();
```

### With Configuration

```php
$result = AiClient::prompt('Hello')
    ->usingProvider('aws-bedrock')
    ->usingModel('anthropic.claude-3-5-sonnet-20241022-v2:0')
    ->withSystemInstruction('You are a helpful assistant.')
    ->withMaxTokens(1000)
    ->withTemperature(0.7)
    ->generateTextResult();
```

### Custom Region

```php
$result = AiClient::prompt('Hello')
    ->usingProvider('aws-bedrock')
    ->usingModel('anthropic.claude-3-5-sonnet-20241022-v2:0')
    ->withCustomOption('region', 'eu-west-1')
    ->generateTextResult();
```

## Development

```bash
# Install dependencies
composer install

# Run tests
composer test

# Run linter
composer lint

# Run static analysis
composer static-analysis

# Format code
composer format
```

## License

MIT
