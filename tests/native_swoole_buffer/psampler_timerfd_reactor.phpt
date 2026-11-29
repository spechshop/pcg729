--TEST--
Swoole reactor handles a psampler timerfd alongside recvfromInto
--EXTENSIONS--
psampler
swoole
--SKIPIF--
<?php
if (!class_exists('MonotonicTimerFd', false)) {
    die('skip requires a build with psampler MonotonicTimerFd');
}
if (!class_exists('Swoole\\Buffer', false)
    || !method_exists('Swoole\\Coroutine\\Socket', 'recvfromInto')) {
    die('skip requires Swoole Buffer and recvfromInto');
}
?>
--FILE--
<?php
require __DIR__ . '/common.inc';

Swoole\Coroutine\run(function () {
    [$receiver, $sender, $port] = udp_pair();
    $buffer = new Swoole\Buffer(128);
    $timer = new MonotonicTimerFd();
    $fd = $timer->fd();
    $ready = new Swoole\Coroutine\Channel(1);

    $watch = Swoole\Event::add($fd, function () use ($timer, $ready) {
        ensure($timer->consume());
        $ready->push(hrtime(true));
    });

    try {
        ensure($watch !== false);
        // The disarmed timer remains registered while UDP is received.
        $packet = "\x80\x08\0\x01" . str_repeat("\0", 8) . "\0\xff";
        receive_packet($receiver, $sender, $port, $buffer, $packet);
        ensure(psampler_binary_slice($buffer) === $packet);
        ensure($ready->isEmpty());

        $deadline = hrtime(true) + 10_000_000;
        $timer->armAbsoluteNs($deadline);
        $woke = $ready->pop(1.0);
        ensure(is_int($woke) && $woke >= $deadline);
        ensure(!$timer->consume());

        $packet[3] = "\x02";
        receive_packet($receiver, $sender, $port, $buffer, $packet);
        ensure(psampler_binary_slice($buffer) === $packet);
    } finally {
        if ($watch !== false) {
            Swoole\Event::del($fd);
        }
        $timer->close();
        $sender->close();
        $receiver->close();
    }
});

echo "cooperative timerfd and native UDP receive OK\n";
?>
--EXPECT--
cooperative timerfd and native UDP receive OK
