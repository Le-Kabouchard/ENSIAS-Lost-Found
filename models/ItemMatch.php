<?php

class ItemMatch
{
    public static function compareText(string $first, string $second): float
    {
        if (trim($first) === '' || trim($second) === '') {
            return 0;
        }

        similar_text(mb_strtolower($first), mb_strtolower($second), $percent);
        return $percent;
    }

    public static function dateProximityScore(string $firstDate, string $secondDate): float
    {
        try {
            $dateA = new DateTime($firstDate);
            $dateB = new DateTime($secondDate);
        } catch (Exception $exception) {
            return 0;
        }

        $days = (int) $dateA->diff($dateB)->format('%a');
        return max(0, 10 - min($days, 10));
    }

    public static function imageSimilarity(array $itemA, array $itemB): float
    {
        if (empty($itemA['image']) || empty($itemB['image'])) {
            return 0;
        }

        $pathA = __DIR__ . '/../public/uploads/' . $itemA['image'];
        $pathB = __DIR__ . '/../public/uploads/' . $itemB['image'];

        if (!file_exists($pathA) || !file_exists($pathB)) {
            return 0;
        }

        $hashA = self::calculateImageHash($pathA);
        $hashB = self::calculateImageHash($pathB);

        if ($hashA === null || $hashB === null) {
            return 0;
        }

        return self::hashSimilarity($hashA, $hashB);
    }

    private static function calculateImageHash(string $path): ?string
    {
        if (!function_exists('imagecreatefromstring') || !function_exists('imagecreatetruecolor')) {
            return null;
        }

        $data = @file_get_contents($path);
        if ($data === false) {
            return null;
        }

        $image = @imagecreatefromstring($data);
        if (!$image) {
            return null;
        }

        $resized = imagecreatetruecolor(8, 8);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, 8, 8, imagesx($image), imagesy($image));
        imagedestroy($image);

        $total = 0;
        $pixels = [];

        for ($y = 0; $y < 8; $y++) {
            for ($x = 0; $x < 8; $x++) {
                $rgb = imagecolorat($resized, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $gray = (int) round(($r + $g + $b) / 3);
                $pixels[] = $gray;
                $total += $gray;
            }
        }

        $average = $total / count($pixels);
        $hash = '';

        foreach ($pixels as $gray) {
            $hash .= $gray >= $average ? '1' : '0';
        }

        imagedestroy($resized);

        return $hash;
    }

    private static function hashSimilarity(string $hashA, string $hashB): float
    {
        if (strlen($hashA) !== strlen($hashB)) {
            return 0;
        }

        $differences = 0;
        $length = strlen($hashA);

        for ($i = 0; $i < $length; $i++) {
            if ($hashA[$i] !== $hashB[$i]) {
                $differences++;
            }
        }

        return (1 - $differences / $length) * 100;
    }

    public static function scoreLostToFound(array $lost, array $found): int
    {
        $titleScore = self::compareText($lost['title'], $found['title']) * 0.3;
        $descriptionScore = self::compareText($lost['description'], $found['description']) * 0.25;
        $categoryScore = strtolower(trim($lost['category'])) === strtolower(trim($found['category'])) ? 20 : 0;
        $imageScore = self::imageSimilarity($lost, $found) * 0.15;
        $dateScore = self::dateProximityScore($lost['date_lost'], $found['date_found']) * 1.0;

        return (int) round(min(100, $titleScore + $descriptionScore + $categoryScore + $imageScore + $dateScore));
    }

    public static function scoreFoundToLost(array $found, array $lost): int
    {
        $titleScore = self::compareText($found['title'], $lost['title']) * 0.3;
        $descriptionScore = self::compareText($found['description'], $lost['description']) * 0.25;
        $categoryScore = strtolower(trim($found['category'])) === strtolower(trim($lost['category'])) ? 20 : 0;
        $imageScore = self::imageSimilarity($found, $lost) * 0.15;
        $dateScore = self::dateProximityScore($found['date_found'], $lost['date_lost']) * 1.0;

        return (int) round(min(100, $titleScore + $descriptionScore + $categoryScore + $imageScore + $dateScore));
    }

    public static function findMatchesForLost(PDO $pdo, array $lost): array
    {
        $foundModel = new FoundItem($pdo);
        $foundItems = $foundModel->getAll();
        $matches = [];

        foreach ($foundItems as $found) {
            $score = self::scoreLostToFound($lost, $found);

            if ($score > 50) {
                $matches[] = array_merge($found, ['match_score' => $score]);
            }
        }

        usort($matches, fn ($a, $b) => $b['match_score'] <=> $a['match_score']);

        return array_slice($matches, 0, 10);
    }

    public static function findMatchesForFound(PDO $pdo, array $found): array
    {
        $lostModel = new LostItem($pdo);
        $lostItems = $lostModel->getAll();
        $matches = [];

        foreach ($lostItems as $lost) {
            $score = self::scoreFoundToLost($found, $lost);

            if ($score > 50) {
                $matches[] = array_merge($lost, ['match_score' => $score]);
            }
        }

        usort($matches, fn ($a, $b) => $b['match_score'] <=> $a['match_score']);

        return array_slice($matches, 0, 10);
    }
}
