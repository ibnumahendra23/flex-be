<?php

namespace App\Exceptions;

use App\Helpers\ResponseHelper;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class TranslatableException extends Exception
{
    /**
     * User-friendly error message. Targeted to the end-user.
     *
     * @var string
     */
    protected string $friendlyMessage;

    /**
     * Determine if the exception should be reported.
     *
     * @var bool
     */
    protected bool $shouldReport;

    /**
     * Contextual information about the error.
     *
     * @var array<int|string, mixed>
     */
    protected array $context = [];

    /**
     * Create a new exception instance.
     */
    public function __construct(
        int $status,
        string|array $error,
        string $message,
        ?Throwable $previous = null,
        bool $messageTranslatable = true,
        array $context = [],
        bool $shouldReport = true
    ) {
        $this->shouldReport = $shouldReport;
        $this->friendlyMessage = $messageTranslatable ? __(strval($message)) : $message;

        // Simpan array error langsung sebagai context, kalau string biarkan context default
        $this->context = is_array($error) ? $error : $context;

        parent::__construct(is_string($error) ? $error : $message, $status, $previous);
    }

    /**
     * Render the exception into an HTTP response.
     */
    public function render(Request $request): JsonResponse
    {
        return ResponseHelper::error(
            $this->context,
            $this->friendlyMessage,
            $this->getCode()
        );
    }

    /**
     * Get the context of the error.
     */
    public function context(): array
    {
        return $this->context;
    }

    /**
     * Determine if the exception should use a custom logic for reporting.
     *
     * @return bool
     */
    public function report(): bool
    {
        return !$this->shouldReport;
    }
}
