<?php

declare( strict_types = 1 );

namespace Aysnc\WordPress\PhpAiClientBedrock\Tests;

use Aysnc\WordPress\PhpAiClientBedrock\AwsBedrockTextGenerationModel;
use PHPUnit\Framework\MockObject\MockObject;
use WordPress\AiClient\Files\DTO\File;
use WordPress\AiClient\Messages\DTO\Message;
use WordPress\AiClient\Providers\DTO\ProviderMetadata;
use WordPress\AiClient\Providers\Http\Contracts\HttpTransporterInterface;
use WordPress\AiClient\Providers\Http\Contracts\RequestAuthenticationInterface;
use WordPress\AiClient\Providers\Http\DTO\Response;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\AiClient\Results\DTO\GenerativeAiResult;
use WordPress\AiClient\Results\Enums\FinishReasonEnum;
use WordPress\AiClient\Tools\DTO\FunctionDeclaration;

/**
 * Mock class for testing AwsBedrockTextGenerationModel.
 */
class MockAwsBedrockTextGenerationModel extends AwsBedrockTextGenerationModel {
	/** @var HttpTransporterInterface&MockObject */
	private $mock_http_transporter;

	/** @var RequestAuthenticationInterface&MockObject */
	private $mock_request_authentication;

	/** @var GenerativeAiResult|null */
	private ?GenerativeAiResult $mock_generative_ai_result = null;

	/**
	 * Constructor.
	 *
	 * @param ModelMetadata                             $metadata                    The model metadata.
	 * @param ProviderMetadata                          $provider_metadata           The provider metadata.
	 * @param HttpTransporterInterface&MockObject       $mock_http_transporter       The mock HTTP transporter.
	 * @param RequestAuthenticationInterface&MockObject $mock_request_authentication The mock request authentication.
	 */
	public function __construct(
		ModelMetadata $metadata,
		ProviderMetadata $provider_metadata,
		$mock_http_transporter,
		$mock_request_authentication,
	) {
		parent::__construct( $metadata, $provider_metadata );
		$this->mock_http_transporter       = $mock_http_transporter;
		$this->mock_request_authentication = $mock_request_authentication;
	}

	/**
	 * {@inheritDoc}
	 */
	public function getHttpTransporter(): HttpTransporterInterface {
		return $this->mock_http_transporter;
	}

	/**
	 * {@inheritDoc}
	 */
	public function getRequestAuthentication(): RequestAuthenticationInterface {
		return $this->mock_request_authentication;
	}

	/**
	 * Sets a mock generative AI result to be returned by parseResponseToGenerativeAiResult.
	 *
	 * @param GenerativeAiResult $result The mock result.
	 */
	public function setMockGenerativeAiResult( GenerativeAiResult $result ): void {
		$this->mock_generative_ai_result = $result;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function parseResponseToGenerativeAiResult( Response $response ): GenerativeAiResult {
		if ( $this->mock_generative_ai_result ) {
			return $this->mock_generative_ai_result;
		}
		return parent::parseResponseToGenerativeAiResult( $response );
	}

	// Expose protected methods for testing.

	/**
	 * Exposes getRegion for testing.
	 *
	 * @return string
	 */
	public function exposeGetRegion(): string {
		return $this->getRegion();
	}

	/**
	 * Exposes prepareConverseParams for testing.
	 *
	 * @param list<Message> $prompt The prompt messages.
	 *
	 * @return array<string, mixed> The converse params.
	 */
	public function exposePrepareConverseParams( array $prompt ): array {
		return $this->prepareConverseParams( $prompt );
	}

	/**
	 * Exposes prepareMessagesParam for testing.
	 *
	 * @param list<Message> $prompt The prompt messages.
	 *
	 * @return list<array<string, mixed>> The messages param.
	 */
	public function exposePrepareMessagesParam( array $prompt ): array {
		return $this->prepareMessagesParam( $prompt );
	}

	/**
	 * Exposes prepareFileContent for testing.
	 *
	 * @param File $file The file to prepare.
	 *
	 * @return array<string, mixed> The file content.
	 */
	public function exposePrepareFileContent( File $file ): array {
		return $this->prepareFileContent( $file );
	}

	/**
	 * Exposes getImageFormat for testing.
	 *
	 * @param string $mime_type The MIME type.
	 *
	 * @return string
	 */
	public function exposeGetImageFormat( string $mime_type ): string {
		return $this->getImageFormat( $mime_type );
	}

	/**
	 * Exposes getDocumentFormat for testing.
	 *
	 * @param string $mime_type The MIME type.
	 *
	 * @return string
	 */
	public function exposeGetDocumentFormat( string $mime_type ): string {
		return $this->getDocumentFormat( $mime_type );
	}

	/**
	 * Exposes prepareFunctionDeclarations for testing.
	 *
	 * @param list<FunctionDeclaration> $function_declarations The function declarations.
	 *
	 * @return list<array<string, mixed>> The function declarations.
	 */
	public function exposePrepareFunctionDeclarations( array $function_declarations ): array {
		return $this->prepareFunctionDeclarations( $function_declarations );
	}

	/**
	 * Exposes mapStopReason for testing.
	 *
	 * @param string $stop_reason The stop reason string.
	 *
	 * @return FinishReasonEnum
	 */
	public function exposeMapStopReason( string $stop_reason ): FinishReasonEnum {
		return $this->mapStopReason( $stop_reason );
	}
}
