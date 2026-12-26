<?php

/*
 *  _   _    ____     ___
 * | \ | |  / ___|  / ___|
 * |  \| | | |  _  | |
 * | |\  | | |_| | | |___
 * |_| \_|  \____|  \____|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author XinYueNeko
 * @link https://github.com/NewmoomCat
 *
 */

/**
 * All the NBT Tags
 */

namespace pocketmine\nbt\tag;

use pocketmine\nbt\NBT;

abstract class Tag extends \stdClass implements \Stringable {

	protected $value;

	/**
	 * @return mixed
	 */
	public function &getValue(){
		return $this->value;
	}

	/**
	 * @return mixed
	 */
	public abstract function getType();

	public function setValue($value){
		$this->value = $value;
	}

	/**
	 * @return mixed
	 */
	abstract public function write(NBT $nbt, bool $network = false);

	/**
	 * @return mixed
	 */
	abstract public function read(NBT $nbt, bool $network = false);

	public function __toString() : string{
		return (string) $this->value;
	}
}
