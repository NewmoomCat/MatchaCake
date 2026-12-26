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

namespace pocketmine\network\protocol;

#include <rules/DataPacket.h>

class RemoveBlockPacket extends DataPacket{
	const NETWORK_ID = Info::REMOVE_BLOCK_PACKET;

	public $x;
	public $y;
	public $z;

	public function decode($protocol){
		if($protocol > 84){
			$this->getBlockCoords($this->x, $this->y, $this->z);
		}else{
			if($protocol > 20){
				$this->eid = $this->getLong();
			}else{
				$this->eid = $this->getInt();
			}
			$this->x = $this->getInt();
			$this->z = $this->getInt();
			$this->y = $this->getByte();
		}
	}

	public function encode($protocol){

	}

}
