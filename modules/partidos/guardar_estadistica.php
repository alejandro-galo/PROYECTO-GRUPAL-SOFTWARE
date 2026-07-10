<?php
// modules/partidos/guardar_estadistica.php
require_once '../../config/database.php';

// Validar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_partido = $_POST['id_partido'] ?? 0;
    $id_jugador = $_POST['id_jugador'] ?? 0;
    $id_equipo = $_POST['id_equipo'] ?? 0;
    $accion = $_POST['accion'] ?? '';

    if ($id_partido > 0 && $id_jugador > 0) {
        // Variables para sumar
        $puntos = 0;
        $triples = 0;
        $faltas = 0;

        // Determinar qué sumar según el botón presionado
        if ($accion === 'tiro_libre') $puntos = 1;
        if ($accion === 'doble') $puntos = 2;
        if ($accion === 'triple') { $puntos = 3; $triples = 1; }
        if ($accion === 'falta') $faltas = 1;

        // Actualizar la tabla estadisticas_jugador_partido
        $query = "UPDATE estadisticas_jugador_partido 
                  SET puntos_anotados = puntos_anotados + ?, 
                      triples_anotados = triples_anotados + ?, 
                      faltas_cometidas = faltas_cometidas + ? 
                  WHERE id_partido = ? AND id_jugador = ?";
        
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("iiiii", $puntos, $triples, $faltas, $id_partido, $id_jugador);
        
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Estadística actualizada"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al guardar"]);
        }
    }
}
