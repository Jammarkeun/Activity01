@echo off
echo Fixing all pages...

for %%f in (login.php register.php profile.php settings.php my-lessons.php teach.php messages.php lesson.php learn.php edit-lesson.php about.php contact.php privacy.php terms.php forgot-password.php) do (
    echo Fixing %%f...
    powershell -Command "(Get-Content '%%f') -replace '^<\?php\r?\nsession_start\(\);', '<?php^nrequire_once ''../includes/security.php'';' | Set-Content '%%f'"
    powershell -Command "(Get-Content '%%f') -replace 'style\.css', 'style-2025.css' | Set-Content '%%f'"
)

echo Done!
pause
