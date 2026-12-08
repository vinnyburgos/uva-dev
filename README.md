# Uva Theme

1 - Instalar local by flywheel

2 - Criar projeto chamado uva (clique em advanced options na hora de criar e confirme se está 'uva.local')

3 - Pode colocar admin admin como login e senha

4 - Instalar e ativar plugin All In One Wp Migration

5 - Baixar arquivo da base em:  https://drive.google.com/file/d/1XFV1zTVUEBXTXIPJYC_cP2BHEYrztHkT/view?usp=sharing

6 - Ir no seu admin (uva.local/wp-admin) > All in one wp migration > import e importe o arquivo baixado no passo anterior

7 - Após baixar o projeto vá até o caminho do projeto: uva\app\public\wp-content\themes\uva-theme e abra-o no terminal

8 - digite o comando git remote set-url origin https://gitlab.com/people-interactive/uva/theme.git (lembre-se que deve-se estar dentro do caminho citado no passo anterior)

9 - rode um git fetch, e em seguida um git checkout develop

10 - Instale as dependências
```
npm install
```
Or:
```
yarn
```

5 - Altere o proxy em ```gulpfile.babel.js```:
```js
export const serve = done => {
  server.init({
    proxy: "http://uva.local" // put your local website link here
  });
  done();
};
```

6 - Inicie o ambiente de desenvolvimento:
```bash
npm run dev
```
Or:
```bash
yarn dev
```

OBS:
Ao criar um novo template de página (sempre se basear nos arquivos que estão com 'page-....php'), ir no admin do wordpress e cadastrar uma nova página. No canto direito da página terá um campo chamado "Modelo de Página", lá selecione a página que você acabou de criar no php.