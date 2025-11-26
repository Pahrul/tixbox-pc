<?php
// module/functions.php

function base_url($path = '')
{
    // Ganti '/Tixbox/' sesuai folder root proyekk kamu
    return '/Tixbox/' . ltrim($path, '/');
}
