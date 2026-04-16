<?php

namespace App\Controller; // Namespace donde vive el controlador

// Importamos las clases necesarias
use App\Entity\HistorialDeMovimientos; // Entidad del historial
use App\Form\HistorialDeMovimientosType; // Formulario asociado
use App\Repository\HistorialDeMovimientosRepository; // Repositorio del historial
use App\Repository\ProductosRepository; // Repositorio de productos
use Doctrine\ORM\EntityManagerInterface; // Para persistir datos
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; // Controlador base
use Symfony\Component\HttpFoundation\Request; // Manejo de peticiones HTTP
use Symfony\Component\HttpFoundation\Response; // Respuestas HTTP
use Symfony\Component\Routing\Attribute\Route; // Anotaciones de rutas

// Prefijo común para todas las rutas del controlador
#[Route('/historial/de/movimientos')]
final class HistorialDeMovimientosController extends AbstractController
{
    // Ruta principal: lista todos los registros del historial
    #[Route(name: 'app_historial_de_movimientos_index', methods: ['GET'])]
    public function index(HistorialDeMovimientosRepository $historialDeMovimientosRepository): Response
    {
        // Renderiza la vista pasando todos los registros del historial
        return $this->render('historial_de_movimientos/index.html.twig', [
            'historial_de_movimientos' => $historialDeMovimientosRepository->findAll(),
        ]);
    }

    // Crear un nuevo registro del historial
    #[Route('/new', name: 'app_historial_de_movimientos_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $historialDeMovimiento = new HistorialDeMovimientos(); // Instancia vacía
        $form = $this->createForm(HistorialDeMovimientosType::class, $historialDeMovimiento); // Crea el formulario
        $form->handleRequest($request); // Procesa la petición

        // Si el formulario se envió y es válido
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($historialDeMovimiento); // Prepara para guardar
            $entityManager->flush(); // Ejecuta el guardado en BD

            // Redirige al listado
            return $this->redirectToRoute('app_historial_de_movimientos_index', [], Response::HTTP_SEE_OTHER);
        }

        // Renderiza el formulario
        return $this->render('historial_de_movimientos/new.html.twig', [
            'historial_de_movimiento' => $historialDeMovimiento,
            'form' => $form,
        ]);
    }

    // Mostrar un registro concreto del historial
    #[Route('/{id}', name: 'app_historial_de_movimientos_show', methods: ['GET'])]
    public function show(HistorialDeMovimientos $historialDeMovimiento): Response
    {
        // Renderiza la vista con el registro solicitado
        return $this->render('historial_de_movimientos/show.html.twig', [
            'historial_de_movimiento' => $historialDeMovimiento,
        ]);
    }

    // Editar un registro del historial
    #[Route('/{id}/edit', name: 'app_historial_de_movimientos_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, HistorialDeMovimientos $historialDeMovimiento, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(HistorialDeMovimientosType::class, $historialDeMovimiento); // Formulario con datos existentes
        $form->handleRequest($request); // Procesa la petición

        // Si el formulario es válido, actualiza el registro
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush(); // Guarda los cambios

            return $this->redirectToRoute('app_historial_de_movimientos_index', [], Response::HTTP_SEE_OTHER);
        }

        // Renderiza el formulario de edición
        return $this->render('historial_de_movimientos/edit.html.twig', [
            'historial_de_movimiento' => $historialDeMovimiento,
            'form' => $form,
        ]);
    }

    // Eliminar un registro del historial
    #[Route('/{id}', name: 'app_historial_de_movimientos_delete', methods: ['POST'])]
    public function delete(Request $request, HistorialDeMovimientos $historialDeMovimiento, EntityManagerInterface $entityManager): Response
    {
        // Verifica el token CSRF para evitar ataques
        if ($this->isCsrfTokenValid('delete' . $historialDeMovimiento->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($historialDeMovimiento); // Marca para eliminar
            $entityManager->flush(); // Ejecuta la eliminación
        }

        // Redirige al listado
        return $this->redirectToRoute('app_historial_de_movimientos_index', [], Response::HTTP_SEE_OTHER);
    }

    // Mostrar un producto y su historial asociado
    #[Route('/{id}/muestra', name: 'muestra', methods: ['GET'])]
    public function mostraruno(int $id, ProductosRepository $productosRepository, HistorialDeMovimientosRepository $historialRepository): Response
    {
        // Obtiene el producto clicado
        $producto = $productosRepository->find($id);

        // Obtiene solo los logs asociados a ese producto
        $logs = $historialRepository->findBy(
            ['producto' => $producto->getNombre()], // Filtra por nombre del producto
            ['fecha' => 'DESC'] // Orden descendente por fecha
        );

        // Renderiza la vista del producto con su historial
        return $this->render('producto.html.twig', [
            'producto' => $producto,
            'historial' => $logs,
        ]);
    }

    // Mostrar todos los productos
    #[Route('/productos/mostrar', name: 'mostrar_productos', methods: ['GET'])]
    public function mostrartodos(ProductosRepository $repo): Response
    {
        // Renderiza la lista completa de productos
        return $this->render('mostrarproductos.html.twig', [
            'productos' => $repo->findAll(),
        ]);
    }
}
