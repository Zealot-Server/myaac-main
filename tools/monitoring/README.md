# Monitoramento externo

O workflow consulta o site, a resposta da API de login e a porta TCP do jogo. A
perda de pacotes é medida por ICMP com 20 pacotes; perda igual ou superior a
20% e inferior a 100% causa falha. Perda de 100% pode indicar bloqueio de ICMP
no executor e é registrada como medição desconhecida; a porta TCP do jogo é
verificada separadamente. Uma medição ICMP indisponível é registrada como desconhecida,
pois bloqueio de ping não comprova indisponibilidade do jogo.

As falhas de serviço são enviadas para `server.zealot@gmail.com` pelo Brevo,
com remetente autenticado `contact@zealot.website`. Configure os secrets
`MONITOR_SMTP_USER` (login SMTP do Brevo) e `MONITOR_SMTP_PASSWORD` (chave
SMTP do Brevo) no repositório, sem colocá-los no código. Um job sem os secrets
falha mesmo quando os serviços respondem, para não sugerir que alertas estão
configurados quando não estão.

O GitHub agenda a cada cinco minutos, mas pode atrasar ou deixar de executar
jobs; não é uma garantia de alerta imediato. Cada execução com falha envia um
alerta: quedas prolongadas podem gerar mensagens repetidas. O teste HTTP do
login verifica a resposta da API, não autentica uma conta nem entra no jogo.
