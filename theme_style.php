<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<style>

/* ===================================
   PROFESSIONAL MINIMAL THEME SYSTEM
   (Using CSS Variables)
=================================== */

/* ---------- LIGHT MODE ---------- */
:root{
    --bg-main: #fff7ed;
    --bg-card: #ffffff;
    --bg-soft: #f4f6f9;
    --text-main: #222222;
    --text-muted: #666666;
    --border-color: #e5e7eb;
}

/* ---------- DARK MODE ---------- */
body.dark{
    --bg-main: #1e1e1e;      /* neutral dark gray */
    --bg-card: #817b7b;      /* card surface */
    --bg-soft: #242424;      /* soft sections */
    --text-main: #f7a204;
    --text-muted: #8a6e4b;
    --border-color: #4d4a4a;
}

/* ---------- APPLY VARIABLES ---------- */

body{
    background: var(--bg-main);
    color: var(--text-main);
    transition: background .3s ease, color .3s ease;
}

.card,
.side-box{
    background: var(--bg-card);
    color: var(--text-main);
}
h1, h2, h3, h4, h5, h6{
    color: var(--text-main);
}
p{
    color: var(--text-muted);
}

table{
    background: var(--bg-card);
}

*{
    transition: background .3s ease,
               color .3s ease,
               border-color .3s ease;
}
button {
    background: var(--bg-soft);
    color: var(--text-main);
    border: 1px solid var(--border-color);
}

</style>