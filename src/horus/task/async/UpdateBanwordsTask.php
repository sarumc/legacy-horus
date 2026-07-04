<?php

declare(strict_types=1);

namespace horus\task\async;

use pocketmine\scheduler\AsyncTask;
use horus\Horus;

class UpdateBanwordsTask extends AsyncTask
{
    private string $filePath;
    private int $lastFileSize;

    public function __construct(string $filePath, int $lastFileSize = 0)
    {
        $this->filePath = $filePath;
        $this->lastFileSize = $lastFileSize;
    }

    public function onRun(): void
    {
        if (!file_exists($this->filePath)) {
            $this->setResult(null);
            return;
        }

        $currentSize = filesize($this->filePath);
        if ($currentSize === $this->lastFileSize) {
            $this->setResult(['updated' => false]);
            return;
        }

        $content = file_get_contents($this->filePath);
        $this->setResult([
            'updated' => true,
            'content' => $content,
            'size' => $currentSize
        ]);
    }

    public function onCompletion(): void
    {
        $result = $this->getResult();
        if (is_array($result) && $result['updated'] === true) {
            Horus::$banwords = explode("\n", $result['content']);
            Horus::$banwordsFileSize = $result['size'];
        }
    }
}
