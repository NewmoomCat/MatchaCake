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

class SetDifficultyPacket extends DataPacket{
	const NETWORK_ID = Info::SET_DIFFICULTY_PACKET;

	public $difficulty;

	public function decode($protocol){
		if($protocol > 84){
			$this->difficulty = $this->getUnsignedVarInt();
		}else{
			$this->difficulty = $this->getInt();
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putUnsignedVarInt($this->difficulty);
		}else{
			$this->putInt($this->difficulty);
		}
	}

}
