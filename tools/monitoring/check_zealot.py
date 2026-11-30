#!/usr/bin/env python3
"""External availability checks. Exit nonzero if a service check fails."""
import json
import re
import socket
import subprocess
import sys
import time
import urllib.error
import urllib.request


def retry(check):
    for attempt in range(3):
        try:
            return True, check()
        except (OSError, ValueError, AssertionError) as exc:
            error = str(exc)
            if attempt < 2:
                time.sleep(2)
    return False, error


def website():
    with urllib.request.urlopen('https://www.zealot.website/', timeout=10) as response:
        assert response.status == 200, f'HTTP {response.status}'
        return f'HTTP {response.status}'


def login():
    request = urllib.request.Request('https://api.zealot.website/login', data=b'{}',
                                     headers={'Content-Type': 'application/json'}, method='POST')
    with urllib.request.urlopen(request, timeout=10) as response:
        payload = json.load(response)
        assert payload.get('errorCode') == 3002 and 'UNSUPPORTED_REQUEST_TYPE' in payload.get('errorMessage', ''), 'unexpected login response'
        return 'API respondeu ao pedido de verificacao'


def game():
    with socket.create_connection(('game.zealot.website', 7172), timeout=10):
        return 'porta TCP 7172 acessivel'


def packet_loss():
    result = subprocess.run(['ping', '-c', '20', '-i', '0.2', '-W', '2', 'game.zealot.website'],
                            text=True, capture_output=True, timeout=55, check=False)
    for line in result.stdout.splitlines():
        if 'packet loss' in line.lower():
            match = re.search(r'(\d+(?:\.\d+)?)% packet loss', line, re.I)
            if match:
                loss = float(match.group(1))
                if loss == 100:
                    return True, 'medicao ICMP indisponivel ou bloqueada: ' + line.strip()
                return loss < 20, line.strip()
    return True, 'medicao ICMP indisponivel: ' + result.stderr.strip()[:200]


def main():
    failed = False
    for name, check in [('Site', website), ('Login API', login), ('Jogo TCP', game)]:
        ok, detail = retry(check)
        print(f'{name}: {"OK" if ok else "FALHA"} - {detail}', flush=True)
        failed |= not ok
    try:
        network_ok, detail = packet_loss()
        print('Rede ICMP:', detail, flush=True)
        failed |= not network_ok
    except (OSError, subprocess.TimeoutExpired) as exc:
        print('Rede ICMP: medicao indisponivel:', exc, flush=True)
    return 1 if failed else 0


if __name__ == '__main__':
    sys.exit(main())
