<?php
// app/core/Pagination.php
namespace App\Core;

class Pagination
{
    public static function create($total, $perPage = 3, $currentPage = 1)
    {
        $totalPages = max(1, ceil($total / $perPage));
        $currentPage = max(1, min($currentPage, $totalPages));

        return [
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $currentPage,
            'total_pages' => $totalPages,
            'has_prev' => $currentPage > 1,
            'has_next' => $currentPage < $totalPages,
            'prev_page' => $currentPage - 1,
            'next_page' => $currentPage + 1,
        ];
    }

    public static function render($pagination, $baseUrl)
    {
        if ($pagination['total_pages'] <= 1) return '';

        $html = '<nav><ul class="pagination justify-content-center">';

        // Previous
        $html .= '<li class="page-item ' . (!$pagination['has_prev'] ? 'disabled' : '') . '">';
        $html .= '<a class="page-link" href="' . $baseUrl . '?page=' . $pagination['prev_page'] . '">‹</a></li>';

        // Pages
        for ($i = 1; $i <= $pagination['total_pages']; $i++) {
            if ($i == $pagination['current_page']) {
                $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
            } else {
                $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $i . '">' . $i . '</a></li>';
            }
        }

        // Next
        $html .= '<li class="page-item ' . (!$pagination['has_next'] ? 'disabled' : '') . '">';
        $html .= '<a class="page-link" href="' . $baseUrl . '?page=' . $pagination['next_page'] . '">›</a></li>';

        $html .= '</ul></nav>';
        return $html;
    }
}
