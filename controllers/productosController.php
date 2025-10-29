<?php

use Laminas\Diactoros\Response\JsonResponse;
use Laminas\Diactoros\ServerRequest;

require_once __DIR__ . '/../models/Productos.php';

class productosController
{

    public function obtenerProductos()
    {
        $productos = new Productos;

        return new JsonResponse($productos->get());
    }

    public function cargarProductos(ServerRequest $request)

    {
        $data = $request->getParsedBody();

        if (empty($data)) {
            $json = $request->getBody()->getContents();
            $data = json_decode($json) ?? [];
        }

        $nombre = $data->nombre;
        $precio = $data->precio;
        $codigo_de_barras = $data->codigo_de_barras;
        $cantidad = $data->cantidad;

        // VALIDACIONES

    // Nombre: solo letras, espacios y guiones, mínimo 1 caracter
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s-]+$/', $nombre)) {
        return new JsonResponse(['message' => 'Error en el nombre']);
    }

    // Precio: número positivo con decimales opcionales
    if (!preg_match('/^\d+(\.\d+)?$/', $precio)) {
        return new JsonResponse(['message' => 'Error en el precio']);
    }

    // Código de barras: solo números, longitud típica 8-13
    if (!preg_match('/^\d{8,13}$/', $codigo_de_barras)) {
        return new JsonResponse(['message' => 'Error en el código de barras']);
    }

    // Cantidad: número entero positivo
    if (!preg_match('/^[1-9]\d*$/', $cantidad)) {
        return new JsonResponse(['message' => 'Error en la cantidad']);
    }

        $data_array =
            [
                'nombre' => $nombre,
                'precio' => $precio,
                'codigo_de_barras' => $codigo_de_barras,
                'cantidad' => $cantidad
            ];
        $productos = new Productos;
        return new JsonResponse($productos->create($data_array));
    }
}
