#!/usr/bin/env python3
"""Send a service alert through the authenticated Brevo SMTP relay."""
import os
import smtplib
from email.message import EmailMessage
from pathlib import Path

user = os.environ['MONITOR_SMTP_USER']
password = os.environ['MONITOR_SMTP_PASSWORD']
message = EmailMessage()
message['From'] = 'Zealot Monitor <contact@zealot.website>'
message['To'] = 'server.zealot@gmail.com'
message['Subject'] = '[Zealot] Alerta de monitoramento externo'
message.set_content('O monitoramento externo identificou uma falha.\n\n' + Path('monitor-result.txt').read_text() + '\nExecução: ' + os.environ.get('GITHUB_SERVER_URL', '') + '/' + os.environ.get('GITHUB_REPOSITORY', '') + '/actions/runs/' + os.environ.get('GITHUB_RUN_ID', ''))
with smtplib.SMTP('smtp-relay.brevo.com', 587, timeout=20) as smtp:
    smtp.starttls()
    smtp.login(user, password)
    smtp.send_message(message)
