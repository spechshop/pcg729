# PCG729



OBS: in progress setting

## Descrição
Este repositório contém o projeto `pcg729`, desenvolvido e mantido por `berzersks`. Ele inclui uma estrutura robusta para desenvolvimento em PHP, com diversas dependências e ferramentas configuradas para facilitar o desenvolvimento e a manutenção do código.

## Estrutura do Projeto
Abaixo está uma visão geral da estrutura do projeto:

- **bin/**: Scripts utilitários para construção, configuração e execução.
- **config/**: Arquivos de configuração, incluindo definições de ambiente e extensões.
- **src/**: Código-fonte principal do projeto, organizado em subdiretórios para diferentes funcionalidades.
- **vendor/**: Dependências gerenciadas pelo Composer.

## Dependências
As dependências do projeto são gerenciadas pelo Composer incluído em `bin/composer`.




## Instalar ou atualizar o PHP do ambiente

A [release v1.1.9](https://github.com/spechshop/pcg729/releases/tag/v1.1.9) distribui o `buildroot/bin/php` como um executável estático para Linux x86-64, com PHP 8.5.12 CLI ZTS, Swoole 6.3.0RC1 e psampler 0.8.0. Inclui `MonotonicTimerFd` e a integração com o reactor do Swoole para recepção UDP nativa.

Para instalar ou atualizar para a última release estável sem abrir o menu, execute o comando abaixo.

```bash
curl -fsSL https://raw.githubusercontent.com/spechshop/pcg729/fix-files/bin/update-php | bash -s -- --auto
```

O script atualiza o PHP encontrado no `PATH`, seguindo links simbólicos até o executável, ou instala em `/usr/local/bin/php` se ainda não houver PHP. O modo `--auto` seleciona pela arquitetura e mantém a variante ZTS ou NTS do destino. Para uma primeira instalação, seleciona ZTS. A v1.1.9 oferece a variante ZTS para x86-64.

Para instalar em um caminho separado, por exemplo quando o PHP do sistema é NTS, use `--dest`.

```bash
curl -fsSL https://raw.githubusercontent.com/spechshop/pcg729/fix-files/bin/update-php | bash -s -- --auto --dest "$HOME/.local/bin/pcg729-php"
"$HOME/.local/bin/pcg729-php" -v
```

Execute `bin/update-php` para escolher uma release do GitHub e depois o executável. O menu identifica a **Latest**, as versões estáveis anteriores e as pré-releases pelo título e pela tag. Use as setas e Enter para selecionar, ou Esc para voltar ou cancelar.

Para instalar diretamente a pré-release de teste do `AcousticFingerprintDetector` em um caminho separado, use a tag:

```bash
bin/update-php --auto --tag acoustic-fingerprint-detector-test-20261205 --dest "$HOME/.local/bin/pcg729-php-acoustic-test"
```

O modo automático exige o SHA-256 publicado pelo GitHub, verifica o arquivo antes de executá-lo e evita baixar novamente um binário já instalado com o mesmo checksum.

O instalador requer Linux, Bash, `curl` e GNU coreutils, além de Python 3 quando não há PHP disponível para ler os dados da release. Usa `sudo` se o diretório de destino exigir permissão de escrita.

### Pré-release do PHP com AMD nativo

O build experimental inclui PHP 8.5.12 CLI ZTS estático com musl, Swoole
6.3.0RC1 e psampler 0.8.0. Requer Linux x86-64 com AVX2 e FMA. O AMD usa
o perfil congelado `53762aede5c8`, com pesos e bancos fonéticos embutidos
no executável e carregados direto da memória.
[Pré-release e SHA-256](https://github.com/spechshop/pcg729/releases/tag/amd-native-musl-test-20261210)

Instale pela tag usando um caminho separado para o PHP experimental.

```bash
curl -fsSL https://raw.githubusercontent.com/spechshop/pcg729/fix-files/bin/update-php | bash -s -- \
  --auto --tag amd-native-musl-test-20261210 --dest "$HOME/.local/bin/pcg729-php-amd-test"
"$HOME/.local/bin/pcg729-php-amd-test" -n --ri psampler
```

A saída exibe `Native AMD (experimental) => 53762aede5c8 (ABI C v1)` e
`Native AMD assets => embedded (memory)`.
[API PHP do AMD](https://github.com/berzersks/psampler/blob/master/README.md#uso-em-php)

## Exemplo de compilação

Para compilar o PHP CLI estático com musl, bcg729, psampler, AMD, Opus e Swoole
no Linux x86-64:

```bash
git clone https://github.com/spechshop/pcg729
cd pcg729
bin/setup-runtime
bin/php bin/composer install
bin/php bin/spc download -A --shallow-clone --debug
bin/php bin/spc doctor --auto-fix
bin/spc build --build-cli 'bcg729,psampler,opus,swoole,sockets,filter,standard' --enable-zts --no-strip
buildroot/bin/php --ri psampler
```

O `-A` baixa todas as fontes. As fontes do GitHub usam URLs públicas de versões fixas em `config/source.json`, sem depender da API de releases e tags.

`bin/spc download libamd` baixa o código e o pacote AMD aprovado do repositório
independente `spechshop/libamd`. O SPC usa essa fonte para preparar `libamd_embedded.a`. A fonte
`libamd` fica fora da árvore que o `make clean` do PHP limpa.
O build requer Python 3, `patch` e as ferramentas C/C++.
O PHP final já contém os pesos e bancos fonéticos. Se a branch do psampler
mudar, atualize a cópia em `downloads/psampler` e use uma árvore de fontes
limpa antes de recompilar.

O `bin/setup-runtime` instala o PHP para o sistema e a arquitetura atuais em `bin/php`. Ao executar `bin/spc` diretamente, o PHP vem do `PATH`.

Para verificar o ambiente Linux ARM64 com Docker:

```bash
SPC_USE_ARCH=arm64 bin/spc-alpine-docker doctor
```

Em um host x86-64, habilite a emulação ARM64 no Docker antes de rodar o comando. Em um host ARM64, o script seleciona a arquitetura automaticamente. Os arquivos de build ARM64 ficam em `.spc-docker/aarch64/`. [Documentação do Docker sobre emulação com QEMU](https://docs.docker.com/build/building/multi-platform/#qemu)

## Contribuição
Contribuições são bem-vindas! Siga as etapas abaixo para contribuir:

1. Faça um fork do repositório.
2. Crie uma branch para sua feature ou correção de bug:
   ```bash
   git checkout -b minha-feature
   ```
3. Faça commit das suas alterações:
   ```bash
   git commit -m "Descrição das alterações"
   ```
4. Envie suas alterações:
   ```bash
   git push origin minha-feature
   ```
5. Abra um Pull Request.

## Licença
Este projeto está licenciado sob a licença MIT. Veja o arquivo LICENSE para mais detalhes.
