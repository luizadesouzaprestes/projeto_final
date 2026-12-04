# Acervo Totem

O Acervo Totem é o meu porjeto final da disciplina de Projeto Integrador do curso Técnico em Informática integrado ao Ensino Médio. A ideia é ser uma galeria virtual para artistas independentes, onde cada obra é exposta como se estivesse em um museu: numa moldura ou num "totem" de exposição (daí o nome do site).

## Por que fiz esse projeto?

Muitos artistas independentes não têm onde mostrar o que produzem. Nas redes sociais, os trabalhos aparecem por pouco tempo e logo se perdem no meio de tantos outros conteúdos. Pensando nisso, criei um espaço só para a arte, em que o próprio artista monta a sua galeria e escolhe como cada obra vai aparecer para o público.

Para entrar como artista é preciso ter um código de convite. Esses códigos seriam distribuídos para ONGs e coletivos culturais, assim o acervo tem uma curadoria e não vira uma rede social comum ou fica sujeito a conteúdos indevidos.

## 3 Níveis de Acesso

**Visitante:** qualquer pessoa pode entrar no site sem criar conta, ver as galerias, abrir as obras e fazer pesquisas.

**Apreciador:** quem cria uma conta de visitante pode curtir as obras, ver tudo o que curtiu na página Minhas Interações e falar com o artista pelo Instagram ou e-mail que ele deixou no perfil.

**Expositor:** é o artista. Ele se cadastra usando um código de convite e pode editar o seu perfil, enviar obras, editar e excluir as que já enviou. Na hora de enviar uma obra, ele escolhe uma forma de exposição:

* Sem moldura
* Moldura de renda
* Moldura de madeira
* Vitrine de vidro
* Pedestal de madeira

## O que usei

O site foi feito com PHP e banco de dados MySQL, além de HTML, CSS e JavaScript na parte visual. Para rodar tudo no computador usei o Docker, que já sobe o servidor do site, o banco e o phpMyAdmin juntos.

## Como rodar no seu computador

Primeiro é preciso ter o Docker Desktop instalado e aberto. Depois, no terminal, clone o repositório e entre na pasta:

```bash
git clone https://github.com/luizadesouzaprestes/projeto_final.git
cd projeto_final
```

E suba os containers:

```bash
docker compose up -d --build
```

O site abre em **http://localhost:8080** e o phpMyAdmin em **http://localhost:8081**.

O banco de dados é criado sozinho na primeira vez, usando o arquivo `banco/schema.sql`.

## Códigos de convite para testar

Para testar a conta de artista, use um destes códigos no cadastro. Cada código só funciona uma vez.

```
TOTEM-2026-A1B2
TOTEM-2026-C3D4
TOTEM-2026-E5F6
```

Se precisar de mais, dá para adicionar novos códigos na tabela `convites` pelo phpMyAdmin.

## Como o banco está organizado

O banco tem cinco tabelas. A tabela **usuarios** guarda todas as contas, tanto de visitantes quanto de artistas. Quem é artista também tem um registro em **perfil_artista**, com a descrição, o Instagram, o e-mail de contato e a foto. A tabela **convites** guarda os códigos e quem já usou cada um. As obras ficam em **obras**, junto com a forma de exposição escolhida, e as curtidas ficam em **interacoes**.

O diagrama completo está na pasta `diagramas`.

## Onde fica cada coisa

Todo o site fica dentro da pasta `www`. As páginas principais estão direto nela, e as partes que se repetem em várias páginas (como o cabeçalho, o rodapé e o card das obras) ficam na pasta `includes`. As imagens das molduras, dos totens e da página inicial estão em `www/img`, e as obras e fotos enviadas pelos usuários vão para `www/uploads`.

Se quiser mudar as cores, as fontes ou as imagens do site, é só mexer nas variáveis que ficam no começo do arquivo `style.css`.

## Segurança

Mesmo sendo um projeto escolar, tomei alguns cuidados: as senhas são salvas criptografadas, as consultas ao banco são feitas de forma segura contra SQL Injection, os textos digitados pelos usuários são tratados antes de aparecer na tela e só o dono de uma obra consegue editar ou excluir ela.

## Autoria

Feito por **Luiza Prestes**, **Informática 4**, IFRS Campus Rolante, 2026.
