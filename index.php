<?php namespace x\markdown;

use From, Hook;
use const P;
use function _hit;
use function strpos, x\markdown\from;

function page__content($content) {
    $type = $this->type();
    if ('Markdown' !== $type && 'text/markdown' !== $type) {
        return $content;
    }
    $content = From::markdown($content) ?? "";
    return "" !== $content ? $content : null;
}

function page__description($description) {
    return _hit(page__title(...), [$description], $this);
}

function page__title($title) {
    $type = $this->type();
    if ('Markdown' !== $type && 'text/markdown' !== $type) {
        return $title;
    }
    $title = From::markdown($title, false) ?? "";
    return "" !== $title ? $title : null;
}

function page__type($type) {
    if (false !== strpos(',markdown,md,', ',' . ($this->file->x() ?? P) . ',')) {
        return 'Markdown';
    }
    return $type;
}

Hook::set('page.content', page__content(...), 2);
Hook::set('page.description', page__description(...), 2);
Hook::set('page.title', page__title(...), 2);
Hook::set('page.type', page__type(...), 0);