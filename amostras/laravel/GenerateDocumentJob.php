<?php

declare(strict_types=1);

namespace Portfolio\Documents;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

interface DocumentRenderer
{
    public function render(Document $document): string;
}

final class GenerateDocumentJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [10, 30, 90];

    public function __construct(public readonly int $documentId)
    {
        $this->onQueue('documents');
    }

    public function handle(DocumentRenderer $renderer): void
    {
        $document = Document::query()->findOrFail($this->documentId);

        if ($document->isReady()) {
            return;
        }

        $path = $renderer->render($document);

        $document->markAsReady($path, now());
    }
}
