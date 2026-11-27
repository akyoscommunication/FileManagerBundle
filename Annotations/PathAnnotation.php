<?php

namespace Akyos\FileManagerBundle\Annotations;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
class PathAnnotation
{
	private $field;

	public function __construct(string $field)
	{
		$this->field = $field;
	}

	public function getField()
	{
		return $this->field;
	}
}
