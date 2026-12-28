<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
    public function index()
    {
        return view('/login');
    }

    public function auth()
    {
        $session = session();

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (empty($email) || empty($password)) {
            return "Los datos están llegando vacíos";
        }

        $userModel = new UsuarioModel();

        $user = $userModel->obtenerUsuario($email);

        if (!$user) {
            return redirect()->back()->with('error', 'Usuario no encontrado');
        }

        //  Password incorrecto
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Contraseña incorrecta');
        }
        //dd($user);
        $dataSesion = [
            'user_id'   => $user['id_usuario'],
            'user_nombre' => $user['nombre'],
            'user_idrol' => $user['id_rol'],
            'user_rol' => $user['rol'],
            'user_idproyecto' => $user['id_campana'],
            'user_proyecto' => $user['campania'],
            'is_logged' => true,
        ];
        $session->set($dataSesion);


        if ($user['id_rol'] === "1" || $user['id_rol'] === "2" || $user['id_rol'] === "6" || $user['id_rol'] === "7" ||  $user['id_rol'] === "8" ) { // Admin
            return redirect()->to('/dashboard');
        }
        if ($user['id_rol'] === "5") { // Agente
            return redirect()->to('/dashboard');
        }

        return redirect()->to('/');
    }

    public function forgotPassword()
    {
        return view('forgotpassword');
    }

    public function sendNewPassword()
    {
        $emailInput = trim($this->request->getPost('email'));

        if (empty($emailInput) || !filter_var($emailInput, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Por favor ingresa un correo electrónico válido.');
        }

        $userModel = new UsuarioModel();
        $user = $userModel->obtenerUsuario($emailInput);

        if (!$user) {
            return redirect()->back()->with('error', 'No existe una cuenta asociada a ese correo electrónico.');
        }

        // Generar contraseña aleatoria de 10 caracteres alfanuméricos
        helper('text');
        $newPasswordPlain = random_string('alnum', 10);
        $hashedPassword   = password_hash($newPasswordPlain, PASSWORD_DEFAULT);

        // Actualizar usando la llave primaria real de tu tabla: id_usuario
        $updated = $userModel->update($user['id_usuario'], [
            'password' => $hashedPassword
        ]);

        if (!$updated) {
            return redirect()->back()->with('error', 'No se pudo actualizar la contraseña en la base de datos.');
        }

        // Enviar correo electrónico
        $emailService = \Config\Services::email();

        $emailService->setTo($emailInput);
        $emailService->setSubject('Recuperación de contraseña - REVIX IA');

        $nombreUsuario = esc($user['nombre']);
        $mensaje = "
            <h3>Hola, {$nombreUsuario}</h3>
            <p>Has solicitado restablecer tu contraseña en <strong>REVIX IA</strong>.</p>
            <p>Tu nueva contraseña temporal es: <strong style='font-size:16px;'>{$newPasswordPlain}</strong></p>
            <p>Por seguridad, te recomendamos iniciar sesión y cambiarla por una de tu preferencia.</p>
        ";

        $emailService->setMessage($mensaje);

        if ($emailService->send()) {
            return redirect()->to(site_url('forgotpassword'))
                             ->with('success', 'Hemos enviado una nueva contraseña a tu correo electrónico.');
        }

        // Si falla el envío SMTP, registra el detalle en writable/logs/
        log_message('error', 'Error enviando correo de recuperación: ' . $emailService->printDebugger(['headers']));
        return redirect()->back()->with('error', 'La contraseña se actualizó, pero hubo un error al enviar el correo.');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url('/'))->with('mensaje', 'Sesión cerrada correctamente');
    }
}
