<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Criando eBooks em Tempo Recorde</title>
  <meta name="description" content="Página de vendas do ebook 'Criando eBooks em Tempo Recorde' – estrutura fiel ao estilo dos prints enviados: herói escuro com verde neon, cards, faixa de bônus, comunidade e módulos." />
  <style>
    :root{
      --bg:#060606;          /* fundo quase preto */
      --panel:#0E0E0E;       /* painéis */
      --muted:#9aa3a9;       /* texto fraco */
      --white:#ffffff;       /* texto principal */
      --green:#31ff76;       /* verde neon botões/acentos */
      --green-2:#19d15e;     /* hover */
      --ring:rgba(49,255,118,.15); /* borda suave */
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif;background:var(--bg);color:var(--white);line-height:1.6;}

    /* utilidades */
    .container{max-width:1180px;margin:0 auto;padding:0 24px}
    .grid{display:grid;gap:20px}
    .btn{display:inline-block;background:var(--green);color:#02130a;font-weight:800;padding:16px 24px;border-radius:12px;text-decoration:none;transition:.2s;box-shadow:0 10px 30px rgba(49,255,118,.15)}
    .btn:hover{background:var(--green-2);transform:translateY(-1px)}
    .eyebrow{display:inline-flex;align-items:center;gap:10px;font-weight:700;color:#c8f7da;opacity:.95;letter-spacing:.3px}
    .eyebrow .dot{width:8px;height:8px;background:var(--green);border-radius:50%}
    .muted{color:var(--muted)}
    .card{background:var(--panel);border-radius:18px;border:1px solid rgba(255,255,255,.06);box-shadow:0 10px 30px rgba(0,0,0,.45)}
    .pill{display:inline-flex;align-items:center;gap:10px;border:1px solid rgba(255,255,255,.08);border-radius:100px;padding:10px 14px;background:linear-gradient(180deg,rgba(255,255,255,.04),rgba(255,255,255,0));}
    .icon{width:26px;height:26px;display:inline-block;border-radius:8px;outline:1px solid rgba(49,255,118,.35);background:radial-gradient(60% 60% at 30% 30%,rgba(49,255,118,.5),rgba(49,255,118,.1));}

    /* HERO */
    .hero{position:relative;overflow:hidden;padding:64px 0 40px;background:
      radial-gradient(1200px 600px at 85% -10%, rgba(40,255,120,.18), transparent 60%),
      radial-gradient(800px 500px at -10% 20%, rgba(40,255,120,.12), transparent 60%),
      linear-gradient(#070707,#0b0b0b);
    }
    .hero .wrap{display:grid;grid-template-columns:1.05fr .95fr;gap:30px;align-items:center}
    .logos{display:flex;align-items:center;gap:18px;margin-bottom:16px}
    .logo{display:flex;align-items:center;gap:10px}
    .logo .mark{width:36px;height:36px;border-radius:999px;background:radial-gradient(circle at 35% 35%, #1cff73, #0a3d20);outline:2px solid rgba(49,255,118,.45)}
    .logo .text{font-weight:900;letter-spacing:.2px}
    .plus{font-weight:900;opacity:.5}
    .hero h1{font-size:clamp(38px,6vw,64px);line-height:1.05;margin:10px 0 12px;text-transform:uppercase;font-weight:900}
    .hero h1 span{display:block}
    .stamp{position:relative;display:inline-flex;justify-content:center;align-items:center;width:min(360px,70%);aspect-ratio:1;border-radius:50%;border:3px dashed rgba(255,255,255,.12);opacity:.9;margin-top:12px}
    .stamp:before{content:"EBOOK";position:absolute;top:16px;font-size:12px;letter-spacing:3px;opacity:.55}
    .stamp strong{font-size:34px;text-align:center;max-width:70%;line-height:1.05}
    .sub{font-size:18px;color:#d7e7dd;margin:14px 0 22px}
    .ctaRow{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
    .notice{font-size:14px;color:#b9d3c3;margin-top:18px}

    .hero-fig{position:relative;}
    .hero-fig .mock{width:100%;height:520px;border-radius:22px;background:
      linear-gradient(135deg,rgba(22,22,22,.6),rgba(30,30,30,.4)),
      url('data:image/svg+xml;utf8,\
      <svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 800 600\'>\
        <defs>\
          <linearGradient id=\'g\' x1=\'0\' x2=\'1\'>\
            <stop offset=\'0\' stop-color=\'%231cff73\' stop-opacity=\'.35'/>\
            <stop offset=\'1\' stop-color=\'%23000000\' stop-opacity=\'0'/>\
          </linearGradient>\
        </defs>\
        <rect width=\'800\' height=\'600\' fill=\'%23000000\'/>\
        <g transform=\'translate(40,40)\' fill=\'none\' stroke=\'%23ffffff\' stroke-opacity=\'.06\'>\
          <rect width=\'720\' height=\'520\' rx=\'18\'/>\
          <g id=\'bars\'>\
            <rect x=\'80\' y=\'400\' width=\'30\' height=\'60\' fill=\'url(%23g)\'/>\
            <rect x=\'140\' y=\'360\' width=\'30\' height=\'100\' fill=\'url(%23g)\'/>\
            <rect x=\'200\' y=\'300\' width=\'30\' height=\'160\' fill=\'url(%23g)\'/>\
            <rect x=\'260\' y=\'330\' width=\'30\' height=\'130\' fill=\'url(%23g)\'/>\
          </g>\
        </g>\
      </svg>') center/cover no-repeat;box-shadow:0 30px 80px rgba(0,0,0,.6);display:grid;place-items:center}
    .hero-fig .mock .stamp{transform:rotate(-12deg)}

    /* seção 2 – dois cards */
    .twocards{padding:56px 0}
    .twocards h2{font-size:clamp(28px,4.8vw,44px);text-align:center;margin-bottom:28px}
    .cards{display:grid;grid-template-columns:1fr 1fr;gap:24px}
    .cards .card{padding:28px;border:1px solid rgba(49,255,118,.25)}
    .cards h3{margin:8px 0 10px}

    /* faixa bônus */
    .ribbon{position:relative;height:70px;overflow:hidden;margin:26px 0;background:transparent}
    .ribbon .tape{position:absolute;left:-10%;right:-10%;top:8px;transform:rotate(-6deg);background:var(--green);color:#03160b;font-weight:900;letter-spacing:.5px;padding:14px 0;border-top:3px solid #0a0; border-bottom:3px solid #0a0;box-shadow:0 10px 30px rgba(49,255,118,.35)}
    .marquee{white-space:nowrap;display:inline-block;animation:roll 14s linear infinite}
    @keyframes roll{to{transform:translateX(-50%)}}

    /* comunidade */
    .community{padding:70px 0}
    .community .grid{grid-template-columns:1fr .95fr;align-items:center}
    .bullet{display:flex;gap:16px;align-items:flex-start;padding:18px;border-radius:16px;background:var(--panel);border:1px solid rgba(255,255,255,.06)}
    .bullet+.bullet{margin-top:16px}

    /* módulos */
    .modules{padding:70px 0}
    .modules h2{text-align:center;font-size:clamp(28px,4.8vw,44px);margin-bottom:26px}
    .modgrid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
    .module{background:#111;border:1px solid rgba(49,255,118,.25);border-radius:18px;padding:26px;text-align:center}
    .module .tag{font-size:12px;color:#9feabf;letter-spacing:.3px}
    .module h4{font-size:20px;margin:10px 0 18px}
    .module .more{margin-top:12px}

    /* CTA final */
    .cta{padding:56px 0;text-align:center}

    /* footer */
    footer{padding:32px 0;color:#97a39a;text-align:center;border-top:1px solid rgba(255,255,255,.06)}

    /* responsivo */
    @media (max-width:1024px){
      .hero .wrap{grid-template-columns:1fr}
      .hero-fig .mock{height:420px}
      .cards{grid-template-columns:1fr}
      .community .grid{grid-template-columns:1fr}
      .modgrid{grid-template-columns:repeat(2,1fr)}
    }
    @media (max-width:560px){
      .modgrid{grid-template-columns:1fr}
      .ribbon .tape{transform:rotate(-4deg)}
    }
  </style>
</head>
<body>

  <!-- HERO -->
  <section class="hero">
    <div class="container wrap">
      <div>
        <div class="logos">
          <div class="logo"><span class="mark" aria-hidden="true"></span><span class="text">Criando eBooks</span></div>
          <span class="plus">+</span>
          <div class="logo"><span class="mark" aria-hidden="true"></span><span class="text">Em Tempo Recorde</span></div>
        </div>
        <h1>
          <span>CONTEÚDO À PROVA</span>
          <span>DE PROCRASTINAÇÃO</span>
        </h1>
        <p class="sub">O método direto ao ponto para planejar, escrever, diagramar e publicar <strong>mesmo começando do zero</strong>.</p>
        <div class="ctaRow">
          <a class="btn" href="#comprar">FAZER MINHA PRÉ-COMPRA</a>
          <span class="pill"><span class="icon"></span><span>PDF + Modelos editáveis</span></span>
        </div>
        <p class="notice">As inscrições serão liberadas em <strong>01/09, às 8h</strong>.</p>
      </div>

      <div class="hero-fig">
        <div class="mock">
          <div class="stamp"><strong>EM TEMPO
            RECORDE</strong></div>
        </div>
      </div>
    </div>
  </section>

  <!-- BLOCOS 2 CARDS -->
  <section class="twocards">
    <div class="container">
      <h2>Velocidade é o único caminho</h2>
      <div class="cards">
        <article class="card">
          <div class="eyebrow"><span class="dot"></span>Produtividade real</div>
          <h3>Seu ebook não pode depender de inspiração.</h3>
          <p class="muted">Siga um processo replicável de brainstorming, outline e escrita rápida. Pare de travar no primeiro parágrafo.</p>
        </article>
        <article class="card">
          <div class="eyebrow"><span class="dot"></span>Método estratégico</div>
          <h3>Escreva de forma estratégica e publicável.</h3>
          <p class="muted">Do zero ao PDF final, com templates e checklists. Público certo, capa certa e 
          páginas que convertem.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- FAIXA BÔNUS -->
  <div class="ribbon" aria-hidden="true">
    <div class="tape">
      <div class="marquee">BÔNUS PARA OS PRIMEIROS INSCRITOS • BÔNUS PARA OS PRIMEIROS INSCRITOS • BÔNUS PARA OS PRIMEIROS INSCRITOS • BÔNUS PARA OS PRIMEIROS INSCRITOS • </div>
    </div>
  </div>

  <!-- COMUNIDADE / ACOMPANHAMENTO -->
  <section class="community">
    <div class="container grid">
      <div>
        <h2 style="font-size:clamp(28px,4.8vw,44px);line-height:1.2">Comunidade com 12 meses de acompanhamento</h2>
        <p class="muted" style="margin:8px 0 18px">Durante um ano inteiro, você terá acesso a:</p>
        <div class="bullet"><span class="icon" aria-hidden="true"></span>
          <div>
            <strong>Lives semanais</strong>
            <p class="muted">Sobre escrita, design e publicação — sempre alinhado aos principais temas do mercado.</p>
          </div>
        </div>
        <div class="bullet"><span class="icon" aria-hidden="true"></span>
          <div>
            <strong>Plantões de tira-dúvidas</strong>
            <p class="muted">Com especialistas em copy, diagramação e distribuição.</p>
          </div>
        </div>
        <div class="bullet"><span class="icon" aria-hidden="true"></span>
          <div>
            <strong>Suporte em até 24h</strong>
            <p class="muted">Todas as suas dúvidas respondidas via comunidade privada.</p>
          </div>
        </div>
      </div>
      <div>
        <div class="card" style="padding:24px 24px 6px;transform:rotate(-6deg);">
          <img alt="Mock de vídeo/aula" style="width:100%;border-radius:16px;border:1px solid rgba(255,255,255,.08)" src="data:image/svg+xml;utf8,
          <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 900 520'>
            <defs>
              <linearGradient id='bg' x1='0' x2='1'>
                <stop offset='0' stop-color='%23060606'/>
                <stop offset='1' stop-color='%230c0c0c'/>
              </linearGradient>
            </defs>
            <rect width='100%' height='100%' fill='url(%23bg)'/>
            <rect x='24' y='24' width='852' height='472' rx='18' fill='none' stroke='white' opacity='.08'/>
            <circle cx='120' cy='260' r='54' fill='%231cff73' opacity='.25' />
            <rect x='180' y='240' width='420' height='36' fill='white' opacity='.08'/>
            <rect x='180' y='290' width='280' height='12' fill='white' opacity='.05'/>
            <rect x='40' y='500' width='820' height='6' fill='white' opacity='.2'/>
          </svg>" />
        </div>
      </div>
    </div>
  </section>

  <!-- MÓDULOS -->
  <section class="modules" id="modulos">
    <div class="container">
      <h2>O que você vai aprender no Criando eBooks:</h2>
      <div class="modgrid">
        <article class="module">
          <div class="tag">MÓDULO 01</div>
          <h4>Mentalidade & Planejamento</h4>
          <p class="muted">Defina tema, público, promessa e sumário usando nossa matriz de clareza.</p>
          <a href="#" class="btn more" data-open="m1">Ler mais</a>
        </article>
        <article class="module">
          <div class="tag">MÓDULO 02</div>
          <h4>Escrita Acelerada</h4>
          <p class="muted">Técnicas de ditado, pomodoro e blocos de conteúdo reutilizáveis.</p>
          <a href="#" class="btn more" data-open="m2">Ler mais</a>
        </article>
        <article class="module">
          <div class="tag">MÓDULO 03</div>
          <h4>Design & Diagramação</h4>
          <p class="muted">Templates prontos, hierarquia, tipografia e exportação perfeita em PDF.</p>
          <a href="#" class="btn more" data-open="m3">Ler mais</a>
        </article>
        <article class="module">
          <div class="tag">MÓDULO 04</div>
          <h4>Publicação & Vendas</h4>
          <p class="muted">Amazon KDP, Hotmart, landing page e sequência de emails que converte.</p>
          <a href="#" class="btn more" data-open="m4">Ler mais</a>
        </article>
      </div>
    </div>
  </section>

  <!-- CTA FINAL -->
  <section class="cta" id="comprar">
    <div class="container" style="text-align:center">
      <h2 style="font-size:clamp(28px,4.8vw,44px);margin-bottom:12px">Garanta seu exemplar com preço de lançamento</h2>
      <p class="muted" style="margin-bottom:22px">Acesso imediato ao PDF + bônus. Atualizações incluídas por 12 meses.</p>
      <a class="btn" href="#">QUERO COMEÇAR AGORA</a>
    </div>
  </section>

  <footer>
    <div class="container">© 2025 • Criando eBooks em Tempo Recorde — Todos os direitos reservados.</div>
  </footer>

  <!-- Modal simples para "Ler mais" -->
  <div id="modal" style="position:fixed;inset:0;background:rgba(0,0,0,.65);display:none;place-items:center;padding:20px">
    <div class="card" style="max-width:680px;width:100%;padding:24px 22px 18px;border:1px solid rgba(49,255,118,.25)">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:10px">
        <strong id="modalTitle" style="font-size:20px">Detalhes do módulo</strong>
        <button id="closeModal" class="btn" style="padding:10px 14px;border-radius:10px">Fechar</button>
      </div>
      <div id="modalBody" class="muted"></div>
    </div>
  </div>

  <script>
    // Scroll reveal leve
    const revealer = new IntersectionObserver(entries=>{
      entries.forEach(en=>{
        if(en.isIntersecting){
          en.target.animate([
            {opacity:0, transform:'translateY(16px)'},
            {opacity:1, transform:'translateY(0)'}
          ],{duration:500, easing:'ease-out'});
          revealer.unobserve(en.target);
        }
      })
    }, {threshold:.12});
    document.querySelectorAll('section, .card').forEach(el=>revealer.observe(el));

    // Modal conteúdo
    const modal = document.getElementById('modal');
    const modalTitle = document.getElementById('modalTitle');
    const modalBody  = document.getElementById('modalBody');
    const openers = document.querySelectorAll('.more');
    const closeModal = document.getElementById('closeModal');

    const content = {
      m1:`<p>• Definição de tema com a matriz Dor-Transformação-Público.<br>• Pesquisa rápida: captar linguagem do leitor em 30 minutos.<br>• Esqueleto (outline) pronto: 8 seções essenciais para qualquer ebook.</p>`,
      m2:`<p>• Técnica dos blocos: escreva capítulos em ordem não linear.<br>• Ditado por voz e revisão guiada.<br>• Checklist de fluidez e cortes sem apego.</p>`,
      m3:`<p>• Tipografia segura (pares prontos).<br>• Capa que vende: 3 layouts editáveis.<br>• Exportação leve e compatível (PDF/X, links e sumário).</p>`,
      m4:`<p>• Publicação na Amazon KDP e Hotmart.<br>• Página de vendas de alta conversão.<br>• Estratégia de lançamento rápido em 7 dias.</p>`
    };

    openers.forEach(btn=>btn.addEventListener('click', e=>{
      e.preventDefault();
      const id = btn.dataset.open;
      modalTitle.textContent = btn.parentElement.querySelector('h4').textContent;
      modalBody.innerHTML = content[id] || '';
      modal.style.display = 'grid';
    }));
    closeModal.addEventListener('click', ()=> modal.style.display='none');
    modal.addEventListener('click', (e)=>{ if(e.target===modal) modal.style.display='none' });
  </script>
</body>
</html>
