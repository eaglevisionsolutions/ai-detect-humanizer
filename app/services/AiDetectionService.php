<?php
// app/services/AiDetectionService.php

class AiDetectionService {
    public function analyzePerplexity($text) {
        // Placeholder: return a random score for now
        return rand(30, 70) + mt_rand() / mt_getrandmax();
    }
    public function detectPatterns($text) {
        // Placeholder: detect simple patterns
        $patterns = [];
        if (preg_match('/(In conclusion|Overall|To summarize)/i', $text)) {
            $patterns[] = 'ai_transitions';
        }
        if (preg_match('/\b(very|really|extremely)\b/i', $text)) {
            $patterns[] = 'repetitive_structure';
        }
        return $patterns;
    }
    public function analyzeLinguistics($text) {
        // Placeholder: check for repeated words
        $words = str_word_count(strtolower($text), 1);
        $counts = array_count_values($words);
        $repetitive = array_filter($counts, function($c) { return $c > 5; });
        return [
            'repetitive_words' => array_keys($repetitive),
            'unique_word_count' => count(array_unique($words)),
        ];
    }
    public function runStatisticalAnalysis($text) {
        $sentences = preg_split('/[.!?]/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $lengths = array_map('strlen', $sentences);
        return [
            'avg_sentence_length' => $lengths ? array_sum($lengths)/count($lengths) : 0,
            'sentence_count' => count($sentences),
        ];
    }
    public function detectGptMarkers($text) {
        // Placeholder: look for GPT-like phrases
        $markers = [];
        if (stripos($text, 'as an ai language model') !== false) {
            $markers[] = 'gpt_marker';
        }
        return $markers;
    }
    public function detect($text) {
        $perplexity = $this->analyzePerplexity($text);
        $patterns = $this->detectPatterns($text);
        $linguistics = $this->analyzeLinguistics($text);
        $stats = $this->runStatisticalAnalysis($text);
        $gpt = $this->detectGptMarkers($text);
        $confidence = min(100, 40 + count($patterns)*10 + count($gpt)*20 + (60-$perplexity)/2);
        return [
            'isAiGenerated' => $confidence > 60,
            'confidence' => round($confidence, 1),
            'analysis' => [
                'perplexityScore' => round($perplexity, 1),
                'patternMatches' => $patterns,
                'sentenceAnalysis' => $stats,
                'linguistics' => $linguistics,
                'gptMarkers' => $gpt,
                'overallRisk' => $confidence > 80 ? 'HIGH' : ($confidence > 60 ? 'MEDIUM' : 'LOW')
            ],
            'suggestions' => $patterns ? ['Areas that seem most AI-generated'] : []
        ];
    }
}
