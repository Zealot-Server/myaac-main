import importlib.util
import pathlib
import unittest
from unittest.mock import patch

source = pathlib.Path(__file__).parents[1] / 'tools/monitoring/check_zealot.py'
spec = importlib.util.spec_from_file_location('external_monitor', source)
monitor = importlib.util.module_from_spec(spec)
spec.loader.exec_module(monitor)


class PacketLossTests(unittest.TestCase):
    def run_ping(self, stdout):
        class Result:
            stderr = ''
        result = Result()
        result.stdout = stdout
        with patch.object(monitor.subprocess, 'run', return_value=result):
            return monitor.packet_loss()

    def test_loss_threshold(self):
        self.assertTrue(self.run_ping('20 packets transmitted, 19 received, 5% packet loss')[0])
        self.assertFalse(self.run_ping('20 packets transmitted, 16 received, 20% packet loss')[0])
        ok, message = self.run_ping('20 packets transmitted, 0 received, 100% packet loss')
        self.assertTrue(ok)
        self.assertIn('indisponivel', message)

    def test_icmp_unavailable_is_reported_as_unknown(self):
        ok, message = self.run_ping('some other output')
        self.assertTrue(ok)
        self.assertIn('indisponivel', message)

    def test_service_retry_exhausted(self):
        with patch.object(monitor.time, 'sleep'):
            ok, error = monitor.retry(lambda: (_ for _ in ()).throw(OSError('offline')))
        self.assertFalse(ok)
        self.assertEqual(error, 'offline')


if __name__ == '__main__':
    unittest.main()
