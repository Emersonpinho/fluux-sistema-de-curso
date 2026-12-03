# Fluux - Plataforma de Cursos de Tecnologia

Plataforma web de cursos gratuitos de tecnologia, desenvolvida como projeto acadêmico no curso de Análise e Desenvolvimento de Sistemas do **IFPB — Campus Patos** por Pedro Wagner Guilherme Diniz e Emerson de Araújo Pinho, sob orientação do professor Geam.

---

## Sobre o Sistema

O **Fluux** permite que alunos assistam a videoaulas com materiais de apoio, façam comentários em tempo real, salvem cursos favoritos e acompanhem suas matrículas. O sistema conta também com uma área administrativa completa para gerenciamento de cursos, módulos, aulas e alunos.

### Principais Recursos

- **Ambiente do Aluno:**
  - Catálogo de cursos com busca em tempo real.
  - Matrícula automática e instantânea ao acessar as aulas.
  - Player de vídeo integrado (YouTube Embed) com playlist lateral.
  - Materiais de apoio e diagramas complementares por aula.
  - Seção de comentários por aula.
  - Sistema de cursos salvos/favoritos vinculado ao banco de dados.
  - Painel de perfil para gerenciamento de dados cadastrais e foto de perfil.

- **Painel Administrativo:**
  - Dashboard com métricas de alunos, cursos, aulas e matrículas.
  - CRUD completo de cursos com upload de imagem de capa e definição de nível.
  - Gerenciador de aulas e imagens de apoio para cada curso.
  - Gestão de alunos cadastrados e matrículas ativas.

---

## Tecnologias Utilizadas

- **Backend:** PHP 5.4+ e MySQL 5.5+ (PHP 8+ recomendado)
- **Extensões PHP:** mysqli, OpenSSL e mbstring
- **Frontend:** HTML5, CSS3 puro (design responsivo) e JavaScript Vanilla
- **Tipografia:** Poppins e Sora (Google Fonts)
- **Servidor Local Recomendado:** USBWebServer, XAMPP ou Laragon

---

## Estrutura de Pastas

```text
fluux-sistema-de-curso/
├── admin/                  # Painel de controle do administrador
├── assets/                 # Imagens, logos e recursos estáticos
├── aulas/                  # Sala de aula virtual e player dinâmico
├── css/                    # Estilos CSS
├── js/                     # Scripts de busca, favoritos e matrículas
├── pages/                  # Páginas públicas (cursos, sobre, contato, login, cadastro)
├── perfil/                 # Área do aluno e perfil pessoal
├── php/                    # Scripts de autenticação, conexão e manipulação no banco
├── uploads/                # Fotos de perfil e mídias enviadas
├── fluuxbd4.0.sql          # Estrutura do banco de dados MySQL
└── index.php               # Página inicial do catálogo
```

---

## Como Executar Localmente

> PHP 5.4 é uma versão antiga e sem suporte de segurança. A comparação do token CSRF não é em tempo constante nessa versão. Use essa compatibilidade somente em ambiente local ou acadêmico; para publicar o sistema, use PHP 8+.

1. **Clone o repositório:**
   ```bash
   git clone https://github.com/Emersonpinho/fluux-sistema-de-curso.git
   ```

2. **Configure o banco de dados:**
   - Inicie o MySQL e crie o banco de dados `fluux`.
   - Importe o script `fluuxbd4.0.sql`.
   - Em seguida, execute `funcoes.sql`, `procedimentos.sql` e `visao.sql`, nessa ordem. As funções são usadas pela view de relatório de cursos.
   - As telas administrativas de cursos usam esses procedimentos e views para editar, listar indicadores e excluir cursos com seus dados relacionados.
   - Verifique as credenciais no arquivo [`php/conexao.php`](file:///c:/Users/Usuario/Documents/usbwebserver_v8.6.5/usbwebserver/root/3.7-fluux-sistema-de-curso/php/conexao.php).

3. **Inicie o servidor web:**
   - Execute o Apache/PHP e acesse `http://localhost/3.7-fluux-sistema-de-curso/` no navegador.

---

## Desenvolvedores

- **Pedro Wagner Guilherme Diniz** (IFPB — Campus Patos)
- **Emerson de Araújo Pinho** (IFPB — Campus Patos)
- **Orientação:** Prof. Geam
