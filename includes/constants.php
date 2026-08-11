<?php
define("TBL_USERS", "users");
define("COL_USER_ID", "user_id");
define("COL_USER_USERNAME", "username");
define("COL_USER_EMAIL", "email");
define("COL_USER_PASSWORD", "password");
define("COL_USER_PHONE", "phone");
define("COL_USER_ROLE", "role");

define("TBL_SHELTERS", "shelters");
define("COL_SHELTER_ID", "shelter_id");
define("COL_SHELTER_NAME", "name");
define("COL_SHELTER_ADDRESS", "address");
define("COL_SHELTER_CITY", "city");
define("COL_SHELTER_PHONE", "phone");
define("COL_SHELTER_EMAIL", "email");

define("TBL_DOGS", "dogs");
define("COL_DOG_ID", "dog_id");
define("COL_DOG_SHELTER_ID", "shelter_id");
define("COL_DOG_NAME", "name");
define("COL_DOG_BREED", "breed");
define("COL_DOG_AGE", "age");
define("COL_DOG_GENDER", "gender");
define("COL_DOG_SIZE", "size");
define("COL_DOG_VACCINATED", "vaccinated");
define("COL_DOG_DESCRIPTION", "description");
define("COL_DOG_STATUS", "status");
define("COL_DOG_IMAGE", "image");

define("TBL_REQUESTS", "adoption_requests");
define("COL_REQUEST_ID", "request_id");
define("COL_REQUEST_USER_ID", "user_id");
define("COL_REQUEST_DOG_ID", "dog_id");
define("COL_REQUEST_DATE", "request_date");
define("COL_REQUEST_STATUS", "status");
define("COL_REQUEST_MESSAGE", "message");
?>