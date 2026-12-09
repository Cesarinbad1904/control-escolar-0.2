<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class TutoresSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('es_ES');
        $db = \Config\Database::connect();

        // Obtenemos todos los IDs de alumnos existentes
        $alumnos = $db->table('alumnos_inscritos')->select('id_alumno')->get()->getResultArray();
        $builder = $db->table('tutores');

        $sexos = ['HOMBRE', 'MUJER'];
        $estudios = ['Secundaria', 'Preparatoria', 'Licenciatura', 'Posgrado', 'Carrera Técnica'];
        $parentescos = ['Madre', 'Padre', 'Abuelo(a)', 'Tío(a)'];
        $estadosCiviles = ['Casado(a)', 'Soltero(a)', 'Unión Libre', 'Divorciado(a)'];
        $salarios = ['$4,000 - $8,000', '$8,001 - $15,000', 'Más de $15,000'];
        $siNo = ['NO', 'SI'];

        // Catálogo oficial de entidades de tu expresión regular
        $entidadesCurp = [
            'AS', 'BC', 'BS', 'CC', 'CS', 'CH', 'CL', 'CM', 'DF', 'DG', 
            'GT', 'GR', 'HG', 'JC', 'MC', 'MN', 'MS', 'NT', 'NL', 'OC', 
            'PL', 'QT', 'QR', 'SP', 'SL', 'SR', 'TC', 'TS', 'TL', 'VZ', 
            'YN', 'ZS', 'NE'
        ];

        foreach ($alumnos as $alumno) {
            // Generación de datos y CURP válida para el Tutor 1
            $sexo1 = $faker->randomElement($sexos);
            $letraSexo1 = ($sexo1 === 'HOMBRE') ? 'H' : 'M';
            $fechaNac1 = $faker->dateTimeBetween('-50 years', '-25 years');
            
            $curp1 = strtoupper($faker->regexify('[A-Z][XAEIOU][A-Z]{2}'))
                   . $fechaNac1->format('ymd')
                   . $letraSexo1
                   . $faker->randomElement($entidadesCurp)
                   . strtoupper($faker->regexify('[B-DF-HJ-NP-TV-Z]{3}'))
                   . strtoupper($faker->regexify('[0-9A-Z][0-9]'));

            // Generación de datos y CURP válida para el Tutor 2
            $sexo2 = $faker->randomElement($sexos);
            $letraSexo2 = ($sexo2 === 'HOMBRE') ? 'H' : 'M';
            $fechaNac2 = $faker->dateTimeBetween('-50 years', '-25 years');
            
            $curp2 = strtoupper($faker->regexify('[A-Z][XAEIOU][A-Z]{2}'))
                   . $fechaNac2->format('ymd')
                   . $letraSexo2
                   . $faker->randomElement($entidadesCurp)
                   . strtoupper($faker->regexify('[B-DF-HJ-NP-TV-Z]{3}'))
                   . strtoupper($faker->regexify('[0-9A-Z][0-9]'));

            $data = [
                'id_alumno'               => $alumno['id_alumno'],
                'curp_tutor'              => $curp1,
                'nombre_tutor'            => mb_strtoupper(mb_substr($faker->firstName($sexo1 === 'HOMBRE' ? 'male' : 'female'), 0, 25), 'UTF-8'),
                'primer_apellido_tutor'   => mb_strtoupper(mb_substr($faker->lastName(), 0, 25), 'UTF-8'),
                'segundo_apellido_tutor'  => mb_strtoupper(mb_substr($faker->lastName(), 0, 25), 'UTF-8'),
                'sexo_tutor'              => $sexo1,
                'fec_nac_tutor'           => $fechaNac1->format('Y-m-d'),
                'entidad_nac_tutor'       => 'MEXICO',
                'nacionalidad_tutor'      => 'MEXICANA',
                'ocupacion_tutor'         => mb_strtoupper(mb_substr($faker->jobTitle(), 0, 40), 'UTF-8'),
                'estudios_tutor'          => $faker->randomElement($estudios),
                'parentesco_tutor'        => $faker->randomElement($parentescos),
                'salario_tutor'           => $faker->randomElement($salarios),
                'estado_civil_tutor'      => $faker->randomElement($estadosCiviles),
                'email_tutor'             => mb_substr($faker->safeEmail(), 0, 50),
                'rs_tutor'                => 'Facebook',
                'rs_user_tutor'           => mb_substr($faker->userName(), 0, 20),

                // Segundo tutor
                'curp_tutor2'             => $curp2,
                'nombre_tutor2'           => mb_strtoupper(mb_substr($faker->firstName($sexo2 === 'HOMBRE' ? 'male' : 'female'), 0, 25), 'UTF-8'),
                'primer_apellido_tutor2'  => mb_strtoupper(mb_substr($faker->lastName(), 0, 25), 'UTF-8'),
                'segundo_apellido_tutor2' => mb_strtoupper(mb_substr($faker->lastName(), 0, 25), 'UTF-8'),
                'sexo_tutor2'             => $sexo2,
                'ocupacion_tutor2'        => mb_strtoupper(mb_substr($faker->jobTitle(), 0, 40), 'UTF-8'),
                'estudios_tutor2'         => $faker->randomElement($estudios),
                'parentesco_tutor2'       => $faker->randomElement($parentescos),
                'salario_tutor2'          => $faker->randomElement($salarios),
                'estado_civil_tutor2'     => $faker->randomElement($estadosCiviles),
                'email_tutor2'            => mb_substr($faker->safeEmail(), 0, 50),
                'rs_tutor2'               => 'WhatsApp',
                'rs_user_tutor2'          => $faker->numerify('55########'),

                'responsabilidad'         => $faker->randomElement($siNo),
                'recoge'                  => $faker->randomElement($siNo),
                'mov_f'                   => null,
            ];

            $builder->insert($data);
        }
    }
}
