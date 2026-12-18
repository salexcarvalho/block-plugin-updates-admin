# Bloqueador de Atualizações de Plugins com Interface

Este plugin para WordPress permite bloquear atualizações de plugins específicos através de uma interface administrativa simples. Com ele, administradores podem escolher quais plugins não deverão receber atualizações automáticas, evitando alterações indesejadas ou conflitos.

---

## Recursos

- **Interface Administrativa:** Adiciona uma página de menu de nível superior ("Bloquear Atualizações") para gerenciar os plugins que terão suas atualizações bloqueadas.
- **Listagem de Plugins:** Exibe todos os plugins instalados, permitindo selecionar facilmente quais serão bloqueados.
- **Integração com o WordPress:** Utiliza funções nativas para registrar configurações e filtrar atualizações.
- **Segurança:** Evita acesso direto aos arquivos do plugin.

---

## Instalação

1. **Upload do Plugin:**  
   - Copie a pasta do plugin para o diretório `/wp-content/plugins/` do seu site WordPress.

2. **Ativação:**  
   - Acesse o painel administrativo do WordPress.
   - Vá em **Plugins > Plugins Instalados** e ative o plugin "Bloqueador de Atualizações de Plugins com Interface".

3. **Configuração:**  
   - Após ativar, acesse o menu **Bloquear Atualizações** (item de nível superior no menu lateral).
   - Marque os plugins que deseja bloquear e salve as alterações.

---

## Como Funciona

- **Registro da Página de Configurações:**  
  O plugin adiciona uma nova página no menu lateral do WordPress, onde são listados todos os plugins instalados.
  
- **Listagem de Plugins:**  
  Utiliza a função `get_plugins()` para carregar a lista de plugins disponíveis.

- **Armazenamento das Configurações:**  
  As opções selecionadas são salvas no banco de dados por meio da função `register_setting`.

- **Filtro de Atualizações:**  
  O filtro `site_transient_update_plugins` intercepta as atualizações disponíveis e remove os plugins marcados, impedindo que sejam atualizados automaticamente.

---

## Requisitos

- WordPress 4.0 ou superior.
- Permissões administrativas para acessar e modificar as configurações.

---

## Contribuições

Contribuições são bem-vindas! Se desejar melhorar o plugin:
- Envie pull requests.
- Reporte issues no repositório.

---

## Licença

Distribuído sob a licença GPL. Consulte o arquivo de licença para mais detalhes.

---

## Autor

**Sergio Alexandre de Carvalho**

Desenvolvido para oferecer maior controle sobre as atualizações de plugins, permitindo que os administradores mantenham o ambiente WordPress de acordo com suas necessidades.
