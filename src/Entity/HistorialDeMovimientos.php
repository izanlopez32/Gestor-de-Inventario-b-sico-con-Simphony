<?php

namespace App\Entity;

use App\Repository\HistorialDeMovimientosRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HistorialDeMovimientosRepository::class)]
class HistorialDeMovimientos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40)]
    private ?string $producto = null;

    #[ORM\Column]
    private ?int $cantidad_cambiada = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $fecha = null;

    #[ORM\ManyToOne(inversedBy: 'historialDeMovimientos')]
#[ORM\JoinColumn(nullable: false)]
private ?User $user = null;

public function getUser(): ?User
{
    return $this->user;
}

public function setUser(?User $user): static
{
    $this->user = $user;
    return $this;
}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProducto(): ?string
    {
        return $this->producto;
    }

    public function setProducto(string $producto): static
    {
        $this->producto = $producto;

        return $this;
    }

    public function getCantidadCambiada(): ?int
    {
        return $this->cantidad_cambiada;
    }

    public function setCantidadCambiada(int $cantidad_cambiada): static
    {
        $this->cantidad_cambiada = $cantidad_cambiada;

        return $this;
    }

    public function getFecha(): ?\DateTime
    {
        return $this->fecha;
    }

    public function setFecha(\DateTime $fecha): static
    {
        $this->fecha = $fecha;

        return $this;
    }
}
