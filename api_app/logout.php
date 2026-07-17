<?php
// Vide le flag d'authentification JavaScript et renvoie au login
echo "<script>
    sessionStorage.removeItem('user_logged');
    window.location.href = 'login.php';
</script>";
exit();
