import { CommonModule } from '@angular/common';
import { Component, inject } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-login',
  standalone: true,
  imports: [CommonModule, FormsModule],
  templateUrl: './login.html',
})
export class Login {
  private authService = inject(AuthService);

  mostrarFormulario = true;
  sesionIniciada = false;
  modo: 'login' | 'register' = 'login';
  usuario = '';
  contrasena = '';
  mensajeError = '';
  cargando = false;

  constructor() {
    this.authService.checkSession().subscribe({
      next: () => {
        const user = this.authService.currentUser;
        if (user) {
          this.usuario = user.username;
          this.sesionIniciada = true;
        }
      }
    });
  }

  mostrarLogin(): void {
    this.mostrarFormulario = true;
    this.modo = 'login';
    this.mensajeError = '';
  }

  mostrarRegistro(): void {
    this.mostrarFormulario = true;
    this.modo = 'register';
    this.mensajeError = '';
  }

  enviarFormulario(): void {
    const usuario = this.usuario.trim();
    const contrasena = this.contrasena.trim();

    if (!usuario || !contrasena) {
      this.mensajeError = 'Completa usuario y contrasena.';
      return;
    }

    this.cargando = true;
    this.mensajeError = '';

    if (this.modo === 'register') {
      this.registrarYEntrar(usuario, contrasena);
    } else {
      this.iniciarSesion(usuario, contrasena);
    }
  }

  private iniciarSesion(usuario: string, contrasena: string): void {
    this.authService.login(usuario, contrasena).subscribe({
      next: (respuesta: any) => {
        this.cargando = false;

        if (respuesta && respuesta.success) {
          this.usuario = usuario;
          this.sesionIniciada = true;
          this.mostrarFormulario = false;
          this.mensajeError = '';
          return;
        }

        this.mensajeError = respuesta?.message || 'Usuario o contrasena incorrectos.';
      },
      error: (err) => {
        this.cargando = false;
        this.mensajeError = err?.error?.message || 'No se pudo conectar con el servidor.';
      }
    });
  }

  private registrarYEntrar(usuario: string, contrasena: string): void {
    this.authService.register(usuario, contrasena).subscribe({
      next: (respuesta: any) => {
        if (!respuesta || !respuesta.success) {
          this.cargando = false;
          this.mensajeError = respuesta?.message || 'No se pudo registrar el usuario.';
          return;
        }

        this.authService.login(usuario, contrasena).subscribe({
          next: (loginRespuesta: any) => {
            this.cargando = false;

            if (loginRespuesta && loginRespuesta.success) {
              this.usuario = usuario;
              this.sesionIniciada = true;
              this.mostrarFormulario = false;
              this.mensajeError = '';
              return;
            }

            this.mensajeError = loginRespuesta?.message || 'Registro correcto, pero no se pudo iniciar sesion.';
          },
          error: () => {
            this.cargando = false;
            this.mensajeError = 'Registro correcto, pero no se pudo iniciar sesion.';
          }
        });
      },
      error: (err) => {
        this.cargando = false;
        this.mensajeError = err?.error?.message || 'No se pudo conectar con el servidor.';
      }
    });
  }

  cerrarSesion(): void {
    this.authService.logout().subscribe({
      next: () => {
        this.sesionIniciada = false;
        this.usuario = '';
        this.contrasena = '';
        this.mostrarFormulario = false;
        this.mensajeError = '';
        window.location.reload();
      }
    });
  }
}
