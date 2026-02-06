<?php

declare(strict_types=1);

namespace BKindler\BjkMoreSpace\Preview;

use TYPO3\CMS\Backend\Preview\PreviewRendererInterface;
use TYPO3\CMS\Backend\View\BackendLayout\Grid\GridColumnItem;

class SpacerPreviewRenderer implements PreviewRendererInterface
{
    public function renderPageModulePreviewHeader(GridColumnItem $item): string
    {
        return '';
    }

    public function renderPageModulePreviewContent(GridColumnItem $item): string
    {
        $height = 40;
        $record = $item->getRecord();

        // TYPO3 v14+: Record object with has()/get() methods
        // TYPO3 v12/v13: plain array
        if (is_array($record)) {
            $height = (int)($record['tx_bjkmorespace_height'] ?? 40);
        } elseif (is_object($record) && method_exists($record, 'has')) {
            if ($record->has('tx_bjkmorespace_height')) {
                $height = (int)$record->get('tx_bjkmorespace_height');
            }
        }

        return '<div style="
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 8px 12px;
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            border: 1px dashed #6366f1;
            border-radius: 6px;
            min-height: 40px;
            font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif;
        ">
            <svg width="20" height="20" viewBox="0 0 64 64" style="flex-shrink: 0;">
                <line x1="10" y1="8" x2="54" y2="8" stroke="#6366f1" stroke-width="4" stroke-linecap="round"/>
                <line x1="10" y1="56" x2="54" y2="56" stroke="#6366f1" stroke-width="4" stroke-linecap="round"/>
                <line x1="32" y1="16" x2="32" y2="48" stroke="#6366f1" stroke-width="3" stroke-dasharray="4,3"/>
                <polyline points="24,22 32,16 40,22" fill="none" stroke="#6366f1" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <polyline points="24,42 32,48 40,42" fill="none" stroke="#6366f1" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span style="
                font-size: 13px;
                font-weight: 600;
                color: #4338ca;
            ">More Space: <strong>' . $height . ' px</strong></span>
        </div>';
    }

    public function renderPageModulePreviewFooter(GridColumnItem $item): string
    {
        return '';
    }

    public function wrapPageModulePreview(
        string $previewHeader,
        string $previewContent,
        GridColumnItem $item
    ): string {
        return $previewContent;
    }
}
