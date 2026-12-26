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

class BatchPacket extends DataPacket{
	const NETWORK_ID = Info::BATCH_PACKET;

	public $payload;

	public function decode($protocol){
		if($protocol > 107){
			$this->payload = $this->get(true);
		}elseif($protocol > 84){
			$this->payload = $this->getString();
		}else{
			$size = $this->getInt();
			$this->payload = $this->get($size);
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 107){
			$this->put($this->payload);
		}elseif($protocol > 84){
			$this->putString($this->payload);
		}else{
			$this->putInt(strlen($this->payload));
			$this->put($this->payload);
		}
	}

}
