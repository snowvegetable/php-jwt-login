<?php

header('Set-Cookie: jwt_token=;HttpOnly;');
header('Location: http://localhost:8000');

exit();