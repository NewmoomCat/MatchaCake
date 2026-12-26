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

declare(strict_types=1);

namespace pocketmine\block;

use pocketmine\entity\Entity;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\Server;

class EndPortal extends Transparent{

	protected $id = self::END_PORTAL;

	public function __construct(int $meta = 0){
		$this->meta = $meta;
	}

	public function getLightLevel() : int{
		return 1;
	}

	public function getName() : string{
		return "End Portal";
	}

	public function getHardness() : float{
		return -1;
	}

	public function getBlastResistance() : float{
		return 18000000;
	}

	public function isBreakable(Item $item) : bool{
		return false;
	}

	public function hasEntityCollision() : bool{
		return true;
	}

	public function onEntityCollide(Entity $entity) : void{
		if($entity->getLevel()->getDimension() === 2){
			$entity->teleport(Server::getInstance()->getDefaultLevel()->getSafeSpawn());
			$entity->travelToDimension(0);
		}elseif($entity->getLevel()->getDimension() === 0){
			$entity->teleport(Server::getInstance()->getEnderLevel()->getSafeSpawn());
			$entity->travelToDimension(2);
		}
	}

	/*public function onBreak(Item $item, Player $player = null) : bool{
		$result = parent::onBreak($item, $player);

		foreach($this->getAllSides() as $side){
			if($side instanceof self){
				$side->onBreak($item, $player);
			}
		}
		return $result;
	}*/
}
