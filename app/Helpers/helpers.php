<?php

if (!function_exists('getMarkColor')) {
    function getMarkColor($mark)
    {
        if ($mark === 'Нет данных') return 'secondary';

        $numericMark = (float)$mark;
        if ($numericMark < 3) return 'danger';
        if ($numericMark < 4) return 'warning';
        if ($numericMark < 5) return 'info';
        return 'success';
    }
}
