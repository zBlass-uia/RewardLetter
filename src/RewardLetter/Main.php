<?php

namespace RewardLetter;

use pocketmine\plugin\PluginBase;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\item\Item;
use pocketmine\utils\TextFormat as TF;

class Main extends PluginBase implements Listener {

    public $words = ["Discord", "GitHub", "Tizzi", "HCF", "Craftman"];
    public $currentWord = null;
    public $active = false;

    public function onEnable() {
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->startNextWord();
        $this->getLogger()->info(TF::GREEN . "RewardLetter habilitado!");
    }

    public function startNextWord() {
        if(count($this->words) === 0){
            $this->getServer()->broadcastMessage(TF::YELLOW . "[RewardLetter] No hay más palabras activas.");
            $this->active = false;
            return;
        }
        $this->currentWord = array_shift($this->words);
        $this->active = true;
        $this->getServer()->broadcastMessage(TF::AQUA . "[RewardLetter] Se recompensara al primer jugador que escriba una palabra.. \n  La palabra del concurso es: " . TF::BOLD . TF::GREEN . $this->currentWord);
    }

    public function onChat(PlayerChatEvent $event) {
        if(!$this->active) return;

        $player = $event->getPlayer();
        $message = trim($event->getMessage());

        if(strcasecmp($message, $this->currentWord) === 0){
            $this->active = false;
            $this->getServer()->broadcastMessage(TF::GOLD . "[RewardLetter] " . TF::RED . $player->getName() . " escribió la palabra correctamente y recibe su recompensa!");
            
            $item = Item::get(Item::DIAMOND_SWORD, 0, 1);
            $player->getInventory()->addItem($item);

            $this->startNextWord();
        }
    }
}
