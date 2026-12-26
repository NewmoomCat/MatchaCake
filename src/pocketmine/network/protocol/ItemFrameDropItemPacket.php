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

class ItemFrameDropItemPacket extends DataPacket{

	const NETWORK_ID = Info::ITEM_FRAME_DROP_ITEM_PACKET;

	public $x;
	public $y;
	public $z;
	public $item;

	public function decode($protocol){
		$this->protocol = $protocol;
		if($protocol > 84){
			$this->getBlockCoords($this->x, $this->y, $this->z);
		}else{
			$this->z = $this->getInt();
			$this->y = $this->getInt();
			$this->x = $this->getInt();
		}
		if($protocol < 92) $this->item = $this->getSlot();
	}

	public function encode($protocol){

	}

}
