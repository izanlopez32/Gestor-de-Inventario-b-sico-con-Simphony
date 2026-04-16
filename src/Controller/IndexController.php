<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; // Controlador base de Symfony
use Symfony\Component\HttpFoundation\Response; // Para devolver respuestas HTTP
use Symfony\Component\Routing\Attribute\Route; // Para definir rutas con atributos
use App\Repository\HistorialDeMovimientosRepository; // Repositorio del historial
use App\Repository\ProductosRepository; // Repositorio de productos

final class IndexController extends AbstractController
{
    // Ruta principal de la aplicación (homepage)
    #[Route('/', name: 'app_index')]
    public function index(
        ProductosRepository $productosRepository,
        HistorialDeMovimientosRepository $historialRepository
    ): Response
    {
        // Variable para acumular el total de unidades en inventario
        $totalArticulos = 0;

        // Recorremos todos los productos y sumamos sus cantidades
        foreach ($productosRepository->findAll() as $producto) {
            $totalArticulos += $producto->getCantidad();
        }

        // Obtiene los 5 productos con menor cantidad en stock
        // [] → sin filtros
        // ['cantidad' => 'ASC'] → orden ascendente (menos stock primero)
        // 5 → límite de resultados
        $productosMenos = $productosRepository->findBy([], ['cantidad' => 'ASC'], 5);

        // Obtiene los 5 últimos movimientos del historial
        // ['fecha' => 'DESC'] → orden descendente (más recientes primero)
        $ultimosMovimientos = $historialRepository->findBy([], ['fecha' => 'DESC'], 5);

        // Renderiza la plantilla index.html.twig enviando los datos calculados
        return $this->render('index.html.twig', [
            'totalArticulos' => $totalArticulos, // Total de unidades en inventario
            'productosMenos' => $productosMenos, // Productos con menos stock
            'ultimosMovimientos' => $ultimosMovimientos, // Últimos movimientos registrados
        ]);
    }
}

