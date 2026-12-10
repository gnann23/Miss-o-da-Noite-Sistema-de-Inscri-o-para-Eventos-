# Tecnologias-para-Internet---Cadastro-de-Produtos-no-Banco-de-Dados-05-11

Uma pequena loja deseja criar uma página em PHP para cadastrar produtos em seu banco de dados.
A aplicação deverá apresentar um formulário no navegador solicitando o nome do produto, a categoria, o preço e a quantidade em estoque. Depois do envio, o PHP deverá receber essas informações, validar os dados e, somente quando estiverem corretos, gravá-los na tabela de produtos.
O nome e a categoria são obrigatórios e não poderão ser armazenados vazios. O preço deverá ser maior que zero e a quantidade em estoque não poderá ser negativa. Caso alguma dessas regras não seja atendida, o sistema deverá informar ao usuário quais dados estão inválidos e não deverá realizar a gravação no banco.
Os valores já preenchidos no formulário deverão permanecer visíveis quando ocorrer algum erro de validação, evitando que o usuário precise digitar tudo novamente.
Antes de salvar os dados, o sistema deverá remover espaços desnecessários dos textos e tratar adequadamente os valores numéricos.
A conexão com o banco deverá ser feita utilizando PDO. A gravação deverá utilizar um comando INSERT com prepared statement e parâmetros nomeados, sem concatenar diretamente os valores recebidos pelo formulário dentro do comando SQL.
Após uma gravação realizada com sucesso, o sistema deverá apresentar uma mensagem confirmando o cadastro do produto.
