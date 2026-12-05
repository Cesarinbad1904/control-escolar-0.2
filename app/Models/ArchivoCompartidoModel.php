<?php

namespace App\Models;

use CodeIgniter\Model;

class ArchivoCompartidoModel extends Model
{
    protected $table            = 'archivos_compartidos';
    protected $primaryKey       = 'id_archivo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'id_docente',
        'titulo',
        'descripcion',
        'nombre_original',
        'nombre_archivo',
        'mime_type',
        'tamano_bytes',
        'estado',
        'revisado_at',
    ];

    public function listarParaDireccion(?string $estado = null): array
    {
        $builder = $this->select('archivos_compartidos.*, docentes.nombre AS docente_nombre, docentes.grado, docentes.grupo')
            ->join('docentes', 'docentes.id_docente = archivos_compartidos.id_docente', 'left');

        if ($estado && in_array($estado, ['pendiente', 'revisado'], true)) {
            $builder->where('archivos_compartidos.estado', $estado);
        }

        return $builder->orderBy('archivos_compartidos.created_at', 'DESC')->findAll();
    }

    public function listarPorDocente(int $idDocente): array
    {
        return $this->where('id_docente', $idDocente)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }
}