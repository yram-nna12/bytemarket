<?php

namespace App\Helpers;

/**
 * Shared path-parsing utilities for product thumbnails and file paths.
 *
 * Replaces identical or near-identical private methods formerly duplicated in
 * Products, Bytefolio, Home, Wallet, Notifications, and Orders controllers.
 */
final class PathHelper
{
    /**
     * Parse a raw preview_path / file_path value (plain string, JSON array, or
     * JSON string) into a flat array of normalised relative paths or URLs.
     *
     * This is the full-featured variant used by Products (supports upload-path
     * extraction and regex fallback).
     */
    public static function parsePathCollection(string $rawValue): array
    {
        $rawValue = trim($rawValue);
        if ($rawValue === '') {
            return [];
        }

        $candidates = [];
        $decoded = json_decode($rawValue, true);
        if (is_array($decoded)) {
            $candidates = array_map(static fn($value): string => trim((string) $value), $decoded);
        } elseif (is_string($decoded)) {
            $candidates = [trim($decoded)];
        } else {
            $candidates = [trim($rawValue)];
        }

        $normalized = [];
        foreach ($candidates as $candidate) {
            $candidate = str_replace('\\/', '/', trim($candidate, " \t\n\r\0\x0B\"'"));
            if ($candidate === '') {
                continue;
            }

            if (str_starts_with($candidate, 'http://') || str_starts_with($candidate, 'https://') || str_starts_with($candidate, 'uploads/')) {
                $normalized[] = $candidate;
                continue;
            }

            $uploadPos = strpos($candidate, 'uploads/');
            if ($uploadPos !== false) {
                $normalized[] = substr($candidate, $uploadPos);
            }
        }

        if ($normalized === [] && preg_match_all('/(?:https?:\/\/[^\s"\']+|uploads\/[A-Za-z0-9_\-\.\/]+)/i', $rawValue, $matches)) {
            foreach ($matches[0] as $match) {
                $match = str_replace('\\/', '/', trim((string) $match));
                if ($match !== '') {
                    $normalized[] = $match;
                }
            }
        }

        return array_values(array_unique(array_filter($normalized)));
    }

    /**
     * Resolve a raw preview_path value to a single absolute thumbnail URL
     * (the newest / last entry when the value is a JSON array).
     *
     * Replaces Wallet::resolvePreviewThumbnail() and
     * Notifications::resolveThumbnailUrl().
     */
    public static function resolvePreviewThumbnail(string $previewPath): string
    {
        $raw = trim($previewPath);
        if ($raw === '') {
            return '';
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded) && !empty($decoded)) {
            $last = end($decoded);
            $raw = is_string($last) ? $last : '';
        }

        $raw = str_replace('\\/', '/', trim($raw));
        if ($raw === '') {
            return '';
        }

        if (preg_match('/^https?:\/\//i', $raw)) {
            return $raw;
        }

        return base_url(ltrim($raw, '/'));
    }
}
