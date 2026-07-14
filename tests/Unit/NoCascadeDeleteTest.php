<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class NoCascadeDeleteTest extends TestCase
{
    public function test_foreign_keys_do_not_use_cascade_delete(): void
    {
        $cartellaMigrazioni = dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR
            . 'database'
            . DIRECTORY_SEPARATOR
            . 'migrations';

        $fileMigrazioni = glob(
            $cartellaMigrazioni
            . DIRECTORY_SEPARATOR
            . '*.php'
        );

        $this->assertNotFalse($fileMigrazioni);
        $this->assertNotEmpty($fileMigrazioni);

        $contenuto = '';

        foreach ($fileMigrazioni as $file) {
            $contenuto .= file_get_contents($file);
        }

        $this->assertStringNotContainsString(
            'cascadeOnDelete(',
            $contenuto,
            'È stato trovato cascadeOnDelete in una migration.'
        );

        $this->assertDoesNotMatchRegularExpression(
            '/onDelete\s*\(\s*[\'"]cascade[\'"]\s*\)/i',
            $contenuto,
            'È stato trovato ON DELETE CASCADE in una migration.'
        );

        $this->assertSame(
            7,
            substr_count($contenuto, '->restrictOnDelete()'),
            'Le sette chiavi esterne del progetto devono '
            . 'mantenere RESTRICT in cancellazione.'
        );
    }
}
