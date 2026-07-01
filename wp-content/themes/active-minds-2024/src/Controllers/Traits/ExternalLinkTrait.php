<?php

namespace ActiveMinds\Controllers\Traits;

trait ExternalLinkTrait
{
    /**
     * Modifies in place the $link array to add a new is_external param and forces target="_blank" for external links
     * @param array $link the link array, passed by reference
     * @return void
     */
    public function handleExternalLink(array &$link): void
    {
        // force 3rd-party URLs to new target and show external URL icon
        if (is_link_external($link['url'])) {
            $link['is_external'] = true;
            $link['target'] = "_blank";
        } else {
            $link['is_external'] = false;
        }
    }
}
