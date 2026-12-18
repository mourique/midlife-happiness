<?php

use Kirby\Cms\Page;

class ReportPage extends Page
{
	public function listedAuthor(): ?Page
	{
		$author = $this->author()->toPage();
		return $author?->isListed() && $author->intendedTemplate()->name() === 'author' ? $author : null;
	}
}
