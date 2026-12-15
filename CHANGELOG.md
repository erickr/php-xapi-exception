CHANGELOG
=========

1.1.0
-----

* added support for PHP 8.4 and 8.5 (explicitly nullable parameters)
* dropped support for PHP < 8.0
* added a PHPUnit test suite

0.2.0
-----

* Added `StatementIdAlreadyExistsException`.
* Added `UnsupportedStatementVersionException`.

0.1.1
-----

Added `conflict` rule to Composer config to prevent having two packages that
provide the same classes.

0.1.0
-----

This is a first release containing common exception classes that can be used by
both xAPI servers and clients.

This package replaces the `xabbuh/xapi-common` package which is now deprecated.
