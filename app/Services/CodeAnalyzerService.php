<?php

namespace App\Services;

use PhpParser\Parser;
use PhpParser\ParserFactory;

class CodeAnalyzerService
{
    /**
     * Extract key parts from code (functions, classes, etc.)
     */
    public function extractKeyParts(string $code, string $language): array
    {
        if ($language === 'python') {
            return $this->analyzePythonCode($code);
        }

        if ($language === 'javascript') {
            return $this->analyzeJavaScriptCode($code);
        }

        return [];
    }

    /**
     * Analyze Python code structure
     */
    private function analyzePythonCode(string $code): array
    {
        $keyParts = [
            'functions' => [],
            'classes' => [],
            'imports' => [],
            'loops' => [],
            'conditionals' => [],
        ];

        // Use regex to extract functions
        preg_match_all('/def\s+(\w+)\s*\(([^)]*)\)/m', $code, $functions);
        if (!empty($functions[1])) {
            $keyParts['functions'] = $functions[1];
        }

        // Extract classes
        preg_match_all('/class\s+(\w+)/m', $code, $classes);
        if (!empty($classes[1])) {
            $keyParts['classes'] = $classes[1];
        }

        // Extract imports
        preg_match_all('/import\s+(\w+)|from\s+(\w+)/m', $code, $imports);
        $keyParts['imports'] = array_filter(array_merge($imports[1], $imports[2]));

        // Check for loops
        if (preg_match('/for\s+\w+\s+in|while\s*\(/m', $code)) {
            $keyParts['loops'] = ['Found'];
        }

        // Check for conditionals
        if (preg_match('/if\s+|elif\s+|else\s*:/m', $code)) {
            $keyParts['conditionals'] = ['Found'];
        }

        return $keyParts;
    }

    /**
     * Analyze JavaScript code structure
     */
    private function analyzeJavaScriptCode(string $code): array
    {
        $keyParts = [
            'functions' => [],
            'classes' => [],
            'imports' => [],
            'asyncOperations' => [],
            'conditionals' => [],
        ];

        // Extract function declarations
        preg_match_all('/(?:function\s+(\w+)|const\s+(\w+)\s*=\s*(?:async\s*)?\(|let\s+(\w+)\s*=\s*(?:async\s*)?(?:function|\())/m', $code, $functions);
        $keyParts['functions'] = array_filter(array_merge($functions[1], $functions[2], $functions[3]));

        // Extract classes
        preg_match_all('/class\s+(\w+)/m', $code, $classes);
        if (!empty($classes[1])) {
            $keyParts['classes'] = $classes[1];
        }

        // Extract imports
        preg_match_all('/import\s+.*from\s+[\'"]([^\'"]+)["\']/m', $code, $imports);
        $keyParts['imports'] = $imports[1] ?? [];

        // Check for async/await
        if (preg_match('/async\s+|await\s+/m', $code)) {
            $keyParts['asyncOperations'] = ['Found'];
        }

        // Check for conditionals
        if (preg_match('/if\s*\(|else|switch\s*\(/m', $code)) {
            $keyParts['conditionals'] = ['Found'];
        }

        return $keyParts;
    }

    /**
     * Check if code has common performance issues
     */
    public function detectPerformanceIssues(string $code, string $language): array
    {
        $issues = [];

        if ($language === 'python') {
            if (preg_match('/for\s+\w+\s+in\s+.*:\s*\n\s*for\s+\w+\s+in/m', $code)) {
                $issues[] = 'Nested loops detected - may have O(n²) complexity';
            }

            if (preg_match('/\[\s*for\s+.+\s+in\s+.+\]/m', $code)) {
                $issues[] = 'List comprehension detected - generally efficient';
            }
        } elseif ($language === 'javascript') {
            if (preg_match('/for\s*\(\s*let|var\s+.*in\s+.*for\s*\(/ms', $code)) {
                $issues[] = 'Nested loops detected - check complexity';
            }

            if (preg_match('/\.map\(.*\.filter\(|\.filter\(.*\.map\(/ms', $code)) {
                $issues[] = 'Multiple array iterations detected';
            }

            if (preg_match('/\.length\s+while/ms', $code)) {
                $issues[] = 'Accessing array length in loop condition';
            }
        }

        return $issues;
    }
}
