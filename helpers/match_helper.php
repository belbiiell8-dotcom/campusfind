<?php
/**
 * Smart Match Helper
 * Calculates recommendation similarity score based on item characteristics:
 * - Category matching (50%)
 * - Location matching (30%)
 * - Item Name string similarity (20%)
 */

function calculateSimilarity(array $lostItem, array $foundItem): float {
    $score = 0.0;
    
    // 1. Category Matching (50%)
    if ((int)$lostItem['category_id'] === (int)$foundItem['category_id']) {
        $score += 50.0;
    }
    
    // 2. Location Matching (30%)
    if ((int)$lostItem['location_id'] === (int)$foundItem['location_id']) {
        $score += 30.0;
    }
    
    // 3. Name Similarity matching using similar_text() (20%)
    $name1 = strtolower(trim($lostItem['item_name']));
    $name2 = strtolower(trim($foundItem['item_name']));
    
    $percent = 0;
    similar_text($name1, $name2, $percent);
    
    // similar_text provides a float percentage from 0 to 100. Let's scale it to 20%
    $score += ($percent / 100.0) * 20.0;
    
    return round($score, 2);
}
