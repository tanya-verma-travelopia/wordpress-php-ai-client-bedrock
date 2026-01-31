<?php

declare( strict_types = 1 );

namespace Aysnc\WordPress\PhpAiClientBedrock\Tests\Integration;

use Aysnc\WordPress\PhpAiClientBedrock\AwsBedrockProvider;
use Exception;
use PHPUnit\Framework\TestCase;
use WordPress\AiClient\AiClient;
use WordPress\AiClient\Files\DTO\File;
use WordPress\AiClient\Messages\DTO\MessagePart;
use WordPress\AiClient\Tools\DTO\FunctionDeclaration;

/**
 * Integration tests for the AWS Bedrock provider.
 *
 * Requires AWS_BEDROCK_API_KEY environment variable to be set.
 *
 * @group integration
 */
class AwsBedrockIntegrationTest extends TestCase {
	/**
	 * The model ID to use for tests.
	 *
	 * @var string
	 */
	private string $model_id;

	/**
	 * The tool model ID, or null if not set.
	 *
	 * @var string|null
	 */
	private ?string $tool_model_id;

	/**
	 * The image model ID, or null if not set.
	 *
	 * @var string|null
	 */
	private ?string $image_model_id;

	/**
	 * The image file path, or null if not set.
	 *
	 * @var string|null
	 */
	private ?string $image_file_path;

	/**
	 * The image data URI, or null if not set.
	 *
	 * @var string|null
	 */
	private ?string $image_data_uri;

	/**
	 * Writes a line to stderr so it shows in test output.
	 *
	 * @param string $message The message to print.
	 */
	private static function log( string $message ): void {
		if ( (int) getenv( 'SHELL_VERBOSITY' ) < 1 ) {
			return;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- Test output, no WordPress.
		fwrite( STDERR, $message . "\n" );
	}

	protected function setUp(): void {
		parent::setUp();

		$api_key = getenv( 'AWS_BEDROCK_API_KEY' );
		if ( false === $api_key || '' === $api_key ) {
			$this->markTestSkipped( 'AWS_BEDROCK_API_KEY environment variable not set.' );
		}

		AiClient::defaultRegistry()->registerProvider( AwsBedrockProvider::class );

		$model_id       = getenv( 'AWS_BEDROCK_MODEL_ID' );
		$this->model_id = ( false !== $model_id && '' !== $model_id )
			? $model_id
			: 'anthropic.claude-3-5-sonnet-20241022-v2:0';

		$tool_model_id       = getenv( 'AWS_BEDROCK_TOOL_MODEL_ID' );
		$this->tool_model_id = ( false !== $tool_model_id && '' !== $tool_model_id )
			? $tool_model_id
			: null;

		$image_model_id       = getenv( 'AWS_BEDROCK_IMAGE_MODEL_ID' );
		$this->image_model_id = ( false !== $image_model_id && '' !== $image_model_id )
			? $image_model_id
			: null;

		$image_file_path       = getenv( 'AWS_BEDROCK_IMAGE_FILE' );
		$this->image_file_path = ( false !== $image_file_path && '' !== $image_file_path )
			? $image_file_path
			: null;

		$image_data_uri       = getenv( 'AWS_BEDROCK_IMAGE_DATA_URI' );
		$this->image_data_uri = ( false !== $image_data_uri && '' !== $image_data_uri )
			? $image_data_uri
			: null;
	}

	/**
	 * Tests that model listing returns a non-empty list.
	 *
	 * @return void
	 */
	public function testModelListing(): void {
		$models = AwsBedrockProvider::modelMetadataDirectory()->listModelMetadata();
		self::log( '  Models found: ' . count( $models ) );
		$this->assertNotEmpty( $models, 'No models returned from AWS Bedrock.' );
	}

	/**
	 * Tests basic text generation returns a non-empty string.
	 *
	 * @return void
	 */
	public function testTextGeneration(): void {
		$text = AiClient::prompt( 'Say "Hello from AWS Bedrock!" in one short sentence.' )
			->usingModel( AwsBedrockProvider::model( $this->model_id ) )
			->usingMaxTokens( 50 )
			->generateText();

		self::log( '  Response: ' . $text );
		$this->assertNotEmpty( $text, 'Text generation returned empty response.' );
	}

	/**
	 * Tests a simple math question returns a response.
	 *
	 * @return void
	 */
	public function testSimpleMathQuestion(): void {
		$text = AiClient::prompt( 'What is 2+2? Answer in one word.' )
			->usingModel( AwsBedrockProvider::model( $this->model_id ) )
			->usingMaxTokens( 20 )
			->generateText();

		self::log( '  Response: ' . $text );
		$this->assertNotEmpty( $text, 'Math question returned empty response.' );
	}

	/**
	 * Tests text generation with system instruction and temperature.
	 *
	 * @return void
	 */
	public function testWithSystemInstructionAndTemperature(): void {
		$text = AiClient::prompt( 'Write a very short haiku about PHP.' )
			->usingModel( AwsBedrockProvider::model( $this->model_id ) )
			->usingSystemInstruction( 'You are a poetic programmer who loves PHP.' )
			->usingTemperature( 0.9 )
			->usingMaxTokens( 100 )
			->generateText();

		self::log( '  Response: ' . $text );
		$this->assertNotEmpty( $text, 'System instruction + temperature returned empty response.' );
	}

	/**
	 * Tests a counting prompt returns a response.
	 *
	 * @return void
	 */
	public function testCountingTest(): void {
		$text = AiClient::prompt( 'Count from 1 to 3, comma-separated.' )
			->usingModel( AwsBedrockProvider::model( $this->model_id ) )
			->usingMaxTokens( 30 )
			->generateText();

		self::log( '  Response: ' . $text );
		$this->assertNotEmpty( $text, 'Counting test returned empty response.' );
	}

	/**
	 * Tests generateTextResult() returns valid metadata.
	 *
	 * @return void
	 */
	public function testFullResultWithMetadata(): void {
		$result = AiClient::prompt( 'Say hi!' )
			->usingModel( AwsBedrockProvider::model( $this->model_id ) )
			->usingMaxTokens( 20 )
			->generateTextResult();

		$this->assertNotEmpty( $result->toText(), 'Full result returned empty text.' );

		$token_usage = $result->getTokenUsage();
		$this->assertGreaterThan( 0, $token_usage->getPromptTokens(), 'Prompt tokens should be > 0.' );
		$this->assertGreaterThan( 0, $token_usage->getCompletionTokens(), 'Completion tokens should be > 0.' );
		$this->assertGreaterThan( 0, $token_usage->getTotalTokens(), 'Total tokens should be > 0.' );

		$this->assertNotEmpty( $result->getProviderMetadata()->getName(), 'Provider name should not be empty.' );
		$this->assertNotEmpty( $result->getModelMetadata()->getName(), 'Model name should not be empty.' );

		$candidates = $result->getCandidates();
		$this->assertNotEmpty( $candidates, 'Candidates should not be empty.' );
		$this->assertNotEmpty( $candidates[0]->getFinishReason()->value, 'Finish reason value should not be empty.' );

		self::log( '  Response: ' . $result->toText() );
		self::log( '  Tokens: ' . $token_usage->getPromptTokens() . ' in, ' . $token_usage->getCompletionTokens() . ' out, ' . $token_usage->getTotalTokens() . ' total' );
		self::log( '  Provider: ' . $result->getProviderMetadata()->getName() );
		self::log( '  Model: ' . $result->getModelMetadata()->getName() );
		self::log( '  Finish reason: ' . $candidates[0]->getFinishReason()->value );
	}

	/**
	 * Tests text generation with stop sequences.
	 *
	 * @return void
	 */
	public function testWithStopSequences(): void {
		$text = AiClient::prompt( 'Count: one, two, three, four, five' )
			->usingModel( AwsBedrockProvider::model( $this->model_id ) )
			->usingStopSequences( 'four' )
			->usingMaxTokens( 50 )
			->generateText();

		self::log( '  Response: ' . $text );
		$this->assertNotEmpty( $text, 'Stop sequences test returned empty response.' );
	}

	/**
	 * Tests tool calling with function declarations.
	 *
	 * @return void
	 */
	public function testToolCalling(): void {
		if ( null === $this->tool_model_id ) {
			$this->markTestSkipped( 'Tool calling skipped (set AWS_BEDROCK_TOOL_MODEL_ID to enable).' );
		}

		$function = new FunctionDeclaration(
			'get_weather',
			'Gets weather by city name.',
			[
				'type'       => 'object',
				'properties' => [
					'city'  => [ 'type' => 'string' ],
					'units' => [
						'type' => 'string',
						'enum' => [ 'metric', 'imperial' ],
					],
				],
				'required'   => [ 'city' ],
			],
		);

		$result = AiClient::prompt( 'Use get_weather for Paris in metric units.' )
			->usingModel( AwsBedrockProvider::model( $this->tool_model_id ) )
			->usingFunctionDeclarations( $function )
			->usingMaxTokens( 100 )
			->generateTextResult();

		$candidates = $result->getCandidates();
		$parts      = $candidates[0]->getMessage()->getParts();

		$has_tool_call = false;
		foreach ( $parts as $part ) {
			if ( null !== $part->getFunctionCall() ) {
				$has_tool_call = true;
				break;
			}
		}

		foreach ( $parts as $part ) {
			$fn_call = $part->getFunctionCall();
			if ( null !== $fn_call ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions.json_encode_json_encode -- Test output, no WordPress.
				self::log( '  Tool call: ' . $fn_call->getName() . '(' . (string) json_encode( $fn_call->getArgs() ) . ')' );
			}
		}
		$this->assertTrue( $has_tool_call, 'Model did not return a tool call.' );
	}

	/**
	 * Tests multimodal image input.
	 *
	 * @return void
	 */
	public function testImageInput(): void {
		if ( null === $this->image_model_id ) {
			$this->markTestSkipped( 'Image test skipped (set AWS_BEDROCK_IMAGE_MODEL_ID to enable).' );
		}

		if ( null === $this->image_file_path && null === $this->image_data_uri ) {
			$this->markTestSkipped( 'Image test skipped (set AWS_BEDROCK_IMAGE_FILE or AWS_BEDROCK_IMAGE_DATA_URI).' );
		}

		$image_file = null !== $this->image_file_path
			? new File( $this->image_file_path )
			: new File( (string) $this->image_data_uri );

		$text = AiClient::prompt(
			[
				new MessagePart( $image_file ),
				new MessagePart( 'Describe the image for an accessible ALT text.' ),
			],
		)
			->usingModel( AwsBedrockProvider::model( $this->image_model_id ) )
			->usingMaxTokens( 30 )
			->generateText();

		self::log( '  Response: ' . $text );
		$this->assertNotEmpty( $text, 'Image input test returned empty response.' );
	}

	/**
	 * Tests that an invalid model ID throws an exception.
	 *
	 * @return void
	 */
	public function testInvalidModelHandling(): void {
		$this->expectException( Exception::class );

		AiClient::prompt( 'Test invalid model.' )
			->usingModel( AwsBedrockProvider::model( 'invalid-model-id' ) )
			->usingMaxTokens( 10 )
			->generateText();
	}
}
