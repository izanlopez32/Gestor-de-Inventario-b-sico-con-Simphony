<?php

namespace App\Service;

use App\Entity\HistorialDeMovimientos;
use App\Entity\Productos;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class InventoryManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private Security $security
    ) {}

    public function reposicion_rapida(Productos $producto): void
    {
        // 1. Actualizar cantidad
        $producto->setCantidad($producto->getCantidad()+1);

        // 2. Registrar historial
        $log = new HistorialDeMovimientos();
        $log->setProducto($producto->getNombre()); // aquí sí es string
        $log->setCantidadCambiada(1);
        $log->setFecha(new \DateTime());
        $log->setUser($this->security->getUser());

        $this->em->persist($log);
        $this->em->flush();
    }
    public function añadicion(Productos $producto, int $cantidad): void
    {
    $log = new HistorialDeMovimientos();
    $log->setProducto($producto->getNombre());
    $log->setCantidadCambiada($cantidad);
    $log->setFecha(new \DateTime());
    $log->setUser($this->security->getUser());

    $this->em->persist($log);
    $this->em->flush();
    }

    public function eliminacion(Productos $producto){
    $nombre = $producto->getNombre();

    // Registrar historial de eliminación (opcional)
    $log = new HistorialDeMovimientos();
    $log->setProducto($nombre);
    $log->setCantidadCambiada(0); // o -cantidad si quieres
    $log->setFecha(new \DateTime());
    $log->setUser($this->security->getUser());

    $this->em->persist($log);

    // Eliminar producto
    $this->em->remove($producto);

    // Guardar todo
    $this->em->flush();

    return $nombre; // útil para el JSON
}
    }

