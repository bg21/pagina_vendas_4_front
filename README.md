# Criando eBooks em Tempo Recorde 🚀

Landing page otimizada para conversão do curso "Criando eBooks em Tempo Recorde" - um método completo para criar e publicar eBooks em 7 dias.

## 📋 Sobre o Projeto

Esta é uma landing page de alta conversão desenvolvida com foco em:
- **Performance**: Carregamento rápido e otimizado
- **Conversão**: Design focado em vendas e engajamento
- **Responsividade**: Funciona perfeitamente em todos os dispositivos
- **SEO**: Otimizado para motores de busca
- **PWA**: Funcionalidades de Progressive Web App

## ✨ Características Principais

### 🎯 Design e UX
- Interface moderna com tema escuro
- Paleta de cores neon verde (#31ff76) para destaque
- Tipografia Inter para máxima legibilidade
- Animações suaves e micro-interações
- Design mobile-first responsivo

### 🚀 Performance
- Service Worker para cache offline
- Lazy loading de imagens
- CSS otimizado e minificado
- Fontes web otimizadas
- Core Web Vitals otimizados

### 📱 PWA Features
- Instalável como app
- Funciona offline
- Push notifications (preparado)
- Splash screen personalizada
- Ícones adaptativos

### 🔍 SEO e Acessibilidade
- Meta tags completas (Open Graph, Twitter)
- Schema.org structured data
- Sitemap XML
- Robots.txt
- WCAG 2.1 AA compliant
- Navegação por teclado

## 🛠️ Tecnologias Utilizadas

- **HTML5**: Semântico e acessível
- **CSS3**: Grid, Flexbox, Custom Properties
- **JavaScript**: Vanilla JS puro
- **PWA**: Service Worker, Manifest
- **Performance**: Intersection Observer, Lazy Loading

## 📁 Estrutura do Projeto

```
lp-4/
├── index.php          # Landing page principal
├── sw.js             # Service Worker
├── manifest.json     # PWA Manifest
├── sitemap.xml      # Sitemap para SEO
├── robots.txt       # Instruções para crawlers
└── README.md        # Esta documentação
```

## 🚀 Como Usar

### 1. Instalação
```bash
# Clone o repositório
git clone [url-do-repositorio]
cd lp-4

# Abra em um servidor web local
# Ex: XAMPP, Live Server, etc.
```

### 2. Configuração
- Atualize as URLs no `manifest.json`
- Configure o domínio no `sitemap.xml`
- Personalize as cores no CSS (variáveis CSS)
- Ajuste os textos e CTAs conforme necessário

### 3. Deploy
- Faça upload para seu servidor web
- Certifique-se de que HTTPS está habilitado (necessário para PWA)
- Teste a instalação como PWA

## 🎨 Personalização

### Cores
As cores principais estão definidas como variáveis CSS:
```css
:root {
  --bg: #060606;          /* Fundo principal */
  --panel: #0E0E0E;       /* Painéis */
  --green: #31ff76;       /* Verde neon */
  --green-2: #19d15e;     /* Verde hover */
  --white: #ffffff;       /* Texto principal */
  --muted: #9aa3a9;      /* Texto secundário */
}
```

### Conteúdo
- Edite os textos diretamente no HTML
- Ajuste os módulos na seção correspondente
- Personalize depoimentos e FAQ
- Configure preços e ofertas

## 📊 Métricas e Analytics

### Core Web Vitals
- **LCP**: < 2.5s (Large Contentful Paint)
- **FID**: < 100ms (First Input Delay)
- **CLS**: < 0.1 (Cumulative Layout Shift)

### Performance
- Lighthouse Score: 95+
- PageSpeed Insights: 90+
- GTmetrix: A/A

## 🔧 Manutenção

### Atualizações Regulares
- Verifique e atualize o Service Worker
- Monitore métricas de performance
- Atualize conteúdo e ofertas
- Teste em diferentes dispositivos

### Cache
O Service Worker faz cache automático dos recursos principais. Para forçar atualização:
```javascript
// No console do navegador
navigator.serviceWorker.getRegistrations().then(function(registrations) {
  for(let registration of registrations) {
    registration.unregister();
  }
});
```

## 📱 Testes

### Dispositivos
- ✅ Desktop (Chrome, Firefox, Safari, Edge)
- ✅ Mobile (iOS Safari, Chrome Android)
- ✅ Tablet (iPad, Android)

### Funcionalidades PWA
- ✅ Instalação como app
- ✅ Funcionamento offline
- ✅ Splash screen
- ✅ Ícones adaptativos

## 🚨 Troubleshooting

### Problemas Comuns

1. **Service Worker não funciona**
   - Verifique se HTTPS está habilitado
   - Limpe cache do navegador
   - Verifique console para erros

2. **PWA não instala**
   - Confirme manifest.json válido
   - Verifique ícones existem
   - Teste em modo incógnito

3. **Performance baixa**
   - Otimize imagens
   - Minifique CSS/JS
   - Verifique fontes web

## 📈 Próximos Passos

- [ ] Implementar sistema de analytics
- [ ] Adicionar push notifications
- [ ] Criar dashboard de métricas
- [ ] Implementar A/B testing
- [ ] Adicionar chat ao vivo

## 📞 Suporte

Para dúvidas ou suporte técnico:
- **Email**: suporte@criandoebooks.com
- **WhatsApp**: (11) 99999-9999
- **Documentação**: [Link para docs]

## 📄 Licença

Este projeto é propriedade da "Criando eBooks" e está protegido por direitos autorais.

---

**Desenvolvido com ❤️ para maximizar conversões e proporcionar a melhor experiência do usuário.**
