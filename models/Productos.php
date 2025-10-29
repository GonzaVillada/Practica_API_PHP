<?php

require_once __DIR__ . "/../settings/db.php";

class Productos 
{
    protected $connection;

    public function __construct()
    {
        $this-> connection = db::connect();
    }

    public function get()
    {
        try {
    $query = 'SELECT * FROM productos';
    $stmt = $this->connection->prepare($query);
    $stmt->execute();


    if ($stmt->errno) {
        throw new Exception($stmt->error);
    }

    $resultado = $stmt->get_result();
    $data_array = [];

    while ($data = $resultado->fetch_assoc()) {
        array_push ($data_array, $data); 
    }

    return $data_array;

} 

catch (Exception $e) 
{
    error_log("Error en get(): " . $e->getMessage());
    return []; 
}

    }

    public function create($data)
    {
        $query ='INSERT INTO productos(nombre, precio,codigo_de_barras,cantidad) VALUES (?,?,?,?)';
        try 
        {
          $stmt = $this -> connection->prepare($query);
          $stmt->bind_param('sdii', $data['nombre'],$data['precio'],$data['codigo_de_barras'],$data['cantidad']);
          $stmt->execute();
          if ($stmt->errno) 
            {
              throw new Exception($stmt->error);
            }
         return ['message' => 'producto guardado'];

        }
       catch (Exception $e) 
{
    error_log("Error en create(): " . $e->getMessage());
    
}
    }
}