# Project Queue Rules

- Every queue connection has `'after_commit' => true`, including `sync`, so tests send a job in the same order as production: after the transaction commits, and never when it rolls back. A connection the application does not declare still comes from Laravel's own `config/queue.php` without it, so `config/queue.php` declares every one (`deferred`, `background`, `failover` too). `tests/Architecture/QueueTest.php` fails when a connection lacks it, naming the connection.
- The application has no `jobs` table: `failover` falls back to Redis and then to `deferred`, never to `database`.
- Tests run with the `sync` queue. That a job was dispatched is asserted with `Queue::fake()`; what a job does is tested by letting `sync` run it. How `after_commit` holds a job back is Laravel's behaviour and is not tested here.
