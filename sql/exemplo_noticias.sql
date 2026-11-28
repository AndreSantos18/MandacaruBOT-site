-- Notícias de exemplo (opcional). Importe depois do main.sql.
USE mandacaru_bot_website_db;

INSERT IGNORE INTO articles_tb (title, author_id, slug, abstract, content, img, created_on, published_on) VALUES
('MandacaruBOT realiza amistoso para a etapa estadual da OBR', 1, 'mandacarubot-amistoso-etapa-estadual-obr',
 'Depois de semanas de testes de sensores e ajustes no código, o MandacaruBOT realiza um amistoso preparatório para a Olimpíada Brasileira de Robótica.',
 'Depois de semanas de testes de sensores e ajustes no código, o MandacaruBOT realizou um amistoso preparatório para a Olimpíada Brasileira de Robótica.\n\nO seguidor de linha foi o protagonista do dia: a equipe calibrou os sensores, ajustou o controle e repetiu o percurso até chegar a um resultado estável.\n\nO amistoso serviu para treinar a rotina de competição e identificar o que ainda precisa melhorar antes da etapa estadual.',
 'img/seguidor-de-linha.png', '2026-09-20 10:00:00', '2026-09-20 10:00:00'),
('Oficina de Arduino abre vagas para novos integrantes', 1, 'oficina-de-arduino-abre-vagas',
 'Aulas práticas e gratuitas para quem quer dar os primeiros passos em eletrônica e programação.',
 'A oficina de Arduino do MandacaruBOT está com vagas abertas.\n\nAs aulas são práticas e gratuitas, voltadas a quem quer dar os primeiros passos em eletrônica e programação.',
 NULL, '2026-09-12 09:00:00', '2026-09-12 09:00:00'),
('NEI visita a EAJ e MandacaruBOT realiza mostras', 1, 'nei-visita-a-eaj-e-mandacarubot-realiza-mostras',
 'A equipe do MandacaruBOT realizou diversas apresentações para as crianças.',
 'A equipe do MandacaruBOT realizou diversas apresentações para as crianças do NEI durante a visita à EAJ.\n\nOs robôs foram apresentados em funcionamento e as crianças puderam conversar com os integrantes da equipe.',
 'img/visita-nei.png', '2026-08-30 15:00:00', '2026-08-30 15:00:00'),
('Feira de ciências recebe visita do MandacaruBOT', 1, 'feira-de-ciencias-recebe-visita-do-mandacarubot',
 'Demonstração aberta ao público com robôs em ação e conversa com a equipe.',
 'A feira de ciências recebeu o MandacaruBOT em uma demonstração aberta ao público, com robôs em ação e conversa com a equipe.',
 NULL, '2026-08-15 14:00:00', '2026-08-15 14:00:00'),
('Como montamos a bancada de testes da equipe', 1, 'como-montamos-a-bancada-de-testes',
 'Do kit de ferramentas à organização das peças: veja como o laboratório funciona.',
 'Do kit de ferramentas à organização das peças, a bancada de testes é onde os robôs ganham forma.\n\nNeste texto mostramos como o laboratório do MandacaruBOT está organizado.',
 NULL, '2026-07-28 11:00:00', '2026-07-28 11:00:00');
