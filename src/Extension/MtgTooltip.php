<?php
namespace HomeLab\Plugin\Content\MtgTooltip\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

final class MtgTooltip extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return ['onContentPrepare' => 'prepare'];
    }

    public function prepare(ContentPrepareEvent $event): void
    {
        $app  = $this->getApplication();
        $item = $event->getItem();

        if (!$app->isClient('site') || $app->getDocument()->getType() !== 'html'
            || empty($item->text) || !preg_match('/\dx(\s|&nbsp;)/i', $item->text)) {
            return;
        }

        $item->text = $this->wrapCards($item->text, $count);

        if ($count) {
            $wa = $app->getDocument()->getWebAssetManager();
            $wa->registerAndUseStyle('plg_content_mtgtooltip', 'plg_content_mtgtooltip/tooltip.css');
            $wa->registerAndUseScript('plg_content_mtgtooltip', 'plg_content_mtgtooltip/tooltip.js', [], ['defer' => true]);
        }
    }

    private function wrapCards(string $html, ?int &$count): string
    {
        $count = 0;
        $skip  = 0;
        $parts = preg_split('/(<!--.*?-->|<[^>]+>)/s', $html, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($parts as $i => &$part) {
            // Odd entries are tags: leave links, code and scripts alone
            if ($i % 2) {
                if (preg_match('~^<(/?)(a|script|style|pre|code|textarea)\b~i', $part, $m)) {
                    $skip = max(0, $skip + ($m[1] ? -1 : 1));
                }
                continue;
            }
            if ($skip) {
                continue;
            }

            // A quantity and name at the start of a line, e.g. "1x Sol Ring"
            $part = preg_replace_callback(
                '/^((?:\s|&nbsp;)*\d+x(?:\s|&nbsp;)+)([^\r\n]+?)([ \t]*)$/mi',
                function (array $m) use (&$count) {
                    $name = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $name = str_replace(["\u{2019}", "\u{00A0}"], ["'", ' '], $name);
                    // Drop deck-export extras such as "(C21) 263"
                    $name = trim(preg_replace('/\s+\([A-Z0-9]{2,6}\)(\s.*)?$/i', '', $name));
                    $count++;

                    return $m[1] . '<span class="mtg-card" tabindex="0" data-card="'
                        . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '">' . $m[2] . '</span>' . $m[3];
                },
                $part
            );
        }
        unset($part);

        return implode('', $parts);
    }
}
