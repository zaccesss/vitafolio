<?php

namespace App\Exceptions;

use RuntimeException;

/** thrown in place of a query while the database is known to be out. the page then answers at once */
class DatabaseUnavailable extends RuntimeException {}
