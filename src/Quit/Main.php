<?php
namespace Quit;

use pocketmine\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;

class Main extends PluginBase implements Listener{

    private $ipCache = [];

    public function onEnable(){
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->saveDefaultConfig();
        $this->getLogger()->info("Plugin activado por iTzDarkoPvP Dev");
    }

    private function obtenerPaisPorIP($ip){
        if (isset($this->ipCache[$ip])) return $this->ipCache[$ip];

        $json = @file_get_contents("http://ip-api.com/json/" . $ip);
        $data = json_decode($json, true);

        if ($data["status"] === "success"){
            $this->ipCache[$ip] = $data["country"];
            return $data["country"];
        }

        return "Desconocido";
    }

    private function enviarMensajeGlobal($mensaje, $tipo){
        foreach ($this->getServer()->getOnlinePlayers() as $jugador){
            switch ($tipo){
                case 2:
                    $jugador->sendPopup($mensaje);
                    break;
                case 3:
                    $jugador->sendTip($mensaje);
                    break;
                default:
                    $jugador->sendMessage($mensaje);
            }
        }
    }

    public function onJoin(PlayerJoinEvent $evento){
        $jugador = $evento->getPlayer();
        $nombre = $jugador->getName();
        $ip = $jugador->getAddress();
        $pais = $this->obtenerPaisPorIP($ip);

        $plantilla = $this->getConfig()->get("entrada", "(+){name} se conectó desde{pais}");
        $tipo = intval($this->getConfig()->get("tipo_mensajes", 1));
        $mensaje = str_replace(["{name}", "{pais}"], [$nombre, $pais], $plantilla);

        $this->enviarMensajeGlobal($mensaje, $tipo);
        $evento->setJoinMessage("");
    }

    public function onQuit(PlayerQuitEvent $evento){
        $jugador = $evento->getPlayer();
        $nombre = $jugador->getName();
        $ip = $jugador->getAddress();
        $pais = $this->obtenerPaisPorIP($ip);

        $plantilla = $this->getConfig()->get("salida", "(-){name} se desconectó desde{pais}");
        $tipo = intval($this->getConfig()->get("tipo_mensajes", 1));
        $mensaje = str_replace(["{name}", "{pais}"], [$nombre, $pais], $plantilla);

        $this->enviarMensajeGlobal($mensaje, $tipo);
        $evento->setQuitMessage("");
    }
}