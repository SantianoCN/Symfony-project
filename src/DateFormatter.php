<?php

class DateFormatter {
    public static function isValidDateStr(string $date): ?DateTime {
        $formatDate = DateTime::createFromFormat('d-m-Y', $date);
        if ($formatDate && $formatDate->format('d-m-Y') === $date) {
            return $formatDate;
        }

        $formatDate = DateTime::createFromFormat('Y-m-d', $date);
        if ($formatDate && $formatDate->format('Y-m-d') === $date) {
            return $formatDate;
        }

        return null;
    }
}