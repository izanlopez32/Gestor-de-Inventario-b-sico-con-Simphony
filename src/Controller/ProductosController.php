<?php

namespace App\Controller;

use App\Entity\Productos; // Entidad Productos
use App\Form\ProductosType; // Formulario asociado a Productos
use App\Repository\ProductosRepository; // Repositorio para consultar productos
use App\Service\InventoryManager;
use Doctrine\ORM\EntityManagerInterface; // Para persistir cambios en BD
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; // Controlador base
use Symfony\Component\HttpFoundation\Request; // Manejo de peticiones HTTP
use Symfony\Component\HttpFoundation\Response; // Respuestas HTTP
use Symfony\Component\Routing\Attribute\Route; // Anotaciones de rutas
use App\Entity\HistorialDeMovimientos; // Entidad para registrar cambios en inventario

// Prefijo común para todas las rutas de este controlador
#[Route('/productos')]
final class ProductosController extends AbstractController
{
    // Listado de productos
    #[Route(name: 'app_productos_index', methods: ['GET'])]
    public function index(ProductosRepository $productosRepository): Response
    {
        // Renderiza la vista con todos los productos
        return $this->render('productos/index.html.twig', [
            'productos' => $productosRepository->findAll(),
        ]);
    }

#[Route('/new', name: 'app_productos_new', methods: ['GET', 'POST'])]
public function new(Request $request, EntityManagerInterface $entityManager): Response
{
    $producto = new Productos();
    $form = $this->createForm(ProductosType::class, $producto);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

        $entityManager->persist($producto);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'id' => $producto->getId(),
            'nombre' => $producto->getNombre()
        ]);
    }

    return $this->render('productos/new.html.twig', [
        'producto' => $producto,
        'form' => $form,
    ]);
}


    // Mostrar un producto concreto
    #[Route('/{id}', name: 'app_productos_show', methods: ['GET'])]
    public function show(Productos $producto): Response
    {
        return $this->render('productos/show.html.twig', [
            'producto' => $producto,
        ]);
    }

#[Route('/{id}/edit', name: 'app_productos_edit', methods: ['GET', 'POST'])]
public function edit(
    Request $request,
    Productos $producto,
    EntityManagerInterface $entityManager,
    InventoryManager $movimientos
): Response {

    // Cantidad antes de editar
    $cantidadAntigua = $producto->getCantidad();

    $form = $this->createForm(ProductosType::class, $producto);
    $form->handleRequest($request);

if ($form->isSubmitted() && $form->isValid()) {
    $cantidadNueva = $producto->getCantidad();
    $diferencia = $cantidadNueva - $cantidadAntigua;

    if ($diferencia !== 0) {
        $movimientos->añadicion($producto, $diferencia);
    }

    $entityManager->flush();

    return $this->json([
        'success' => true,
        'nuevaCantidad' => $producto->getCantidad(),
        'diferencia' => $diferencia,
        'producto' => $producto->getNombre()
    ]);
}


    return $this->render('productos/edit.html.twig', [
        'producto' => $producto,
        'form' => $form,
    ]);
}


    // Reposición rápida: suma 1 unidad al producto
    #[Route('/{id}/anadicion', name: 'reposicion_rapida', methods: ['GET', 'POST'])]
    public function añadicion(InventoryManager $servicio, Productos $producto): Response
    {
    $servicio->reposicion_rapida($producto);

    return $this->json([
        'success' => true,
        'nuevaCantidad' => $producto->getCantidad()
    ]);
        }

    // Eliminar un producto
#[Route('/{id}', name: 'app_productos_delete', methods: ['POST'])]
public function delete(Request $request, Productos $producto, InventoryManager $servicio): Response
{
    $token = $request->request->get('_token');

    if ($this->isCsrfTokenValid('delete' . $producto->getId(), $token)) {

        $nombre = $servicio->eliminacion($producto);

        return $this->json([
            'success' => true,
            'productoEliminado' => $nombre
        ]);
    }

    return $this->json([
        'success' => false,
        'error' => 'Token CSRF inválido'
    ], 400);
}


}

