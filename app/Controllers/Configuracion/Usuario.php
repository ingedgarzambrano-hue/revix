<?php

namespace App\Controllers\Configuracion;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;
use App\Models\CampanaModel;
use App\Models\RolModel;

use DateTime;

class Usuario extends BaseController
{

    public function index()
    {
        $misDatos = session()->get();
        $rol    = $misDatos['user_idrol'];
        $idCampana    = $misDatos['user_idproyecto'];

        $campanaModel = new CampanaModel();
        $data['campanas'] = $campanaModel
            ->where('activa', 1)
            ->findAll();

        $model = new UsuarioModel();
        $data['usuarios'] = $model->getUsuariosConCampania($idCampana);
        $data['page_title'] = "Gestión de Usuarios";
        //dd($data);

        $RolModel = new RolModel();
        $data['roles'] = $RolModel->findAll();
        //dd($data);

        return view('configuracion/usuario', $data);
    }

    public function nuevo()
    {
        $data['page_title'] = "Control de usuarios";
        return view('configuracion/usuario/nuevo', $data);
    }

    public function guardar()
    {
        try {
            $model = new UsuarioModel();
            $fecha = new \DateTime();
            $passwordDefault = 'Kine$$ik84';
            $rol = $this->request->getPost('usuRol');

            if ($rol == 1 || $rol == 8) { //Admin //Cordinador
                $passwordDefault = 'Comgeni0$$84';
            }
            if ($rol == 6 || $rol == 7) { //Backoffice //QA
                $passwordDefault = 'Comgeni0$$84';
            }
            if ($rol == 2) { //Teamleader
                $passwordDefault = 'KineTeam$$84';
            }

            $customPassword = trim($this->request->getPost('usuContrasena') ?? '');
            $finalPassword  = $customPassword !== '' ? $customPassword : $passwordDefault;

            $data = [
                'usuario'    => $this->request->getPost('usuUsuario'),
                'nombre'     => $this->request->getPost('usuNombre'),
                'correo'     => $this->request->getPost('usuCorreo'),
                'id_rol'     => $this->request->getPost('usuRol'),
                'id_campana' => $this->request->getPost('usuCampana'),
                'activo'     => $this->request->getPost('usuActivo'),
                'password'   => password_hash($finalPassword, PASSWORD_DEFAULT),
            ];
            //dd($data);

            if (!$model->insert($data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Usuario creado correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar Usuario',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function actualizar()
    {
        try {

            $model = new UsuarioModel();
            $id = $this->request->getPost('id');

            $data = [
                'usuario'    => $this->request->getPost('usuUsuario'),
                'nombre'     => $this->request->getPost('usuNombre'),
                'correo'     => $this->request->getPost('usuCorreo'),
                'id_rol'     => $this->request->getPost('usuRol'),
                'id_campana' => $this->request->getPost('usuCampana'),
                'activo'     => $this->request->getPost('usuActivo'),
            ];

            $customPassword = trim($this->request->getPost('usuContrasena') ?? '');
            if ($customPassword !== '') {
                $data['password'] = password_hash($customPassword, PASSWORD_DEFAULT);
            }

            if (!$model->update($id, $data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Usuario actualizado correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al actualizar usuario',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function cambiarCampana()
    {
        // Validar que la petición sea AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Acceso no permitido']);
        }

        $nuevaCampana = $this->request->getPost('campana');

        // 3. Validaciones de seguridad
        if (empty($nuevaCampana)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'No se recibió ninguna campaña'
            ]);
        }

        if (session()->get('user_idrol') != "1") {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'No tienes permisos de administrador'
            ]);
        }

        session()->set('user_idproyecto', $nuevaCampana);

        $nomProyecto = ($nuevaCampana == '1') ? "WOM" : (($nuevaCampana == '2') ? "Vodafone" : "3");

        session()->set('user_proyecto', $nomProyecto);

        return $this->response->setJSON([
            'status'  => 'success',
            'campana' => session()->get()
        ]);
    }
}
