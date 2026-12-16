@echo off
rem Inicia o site em http://localhost:8000 com o PHP do XAMPP.
cd /d "%~dp0"
set PHP=C:\xampp\php\php.exe
if not exist "%PHP%" set PHP=php
echo Site em http://localhost:8000  (Ctrl+C para parar)
"%PHP%" -S localhost:8000 -t public
