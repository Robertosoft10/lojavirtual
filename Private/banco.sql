/*
create database db_loja_virtual;
	use db_loja_virtual;

	create table tb_usuarios(
		idUser int not null auto_increment,
		nomeUser varchar(100),
		cpfUser varchar(20),
		emailUser varchar(30),
		senhaUser varchar(255),
		dataUser varchar(255),
        primary key(idUser)
		);

 create table tb_itens(
	idItem int not null auto_increment,
	nomeItem  varchar(255),
	precoItem  varchar(20),
	valorItem  varchar(20),
	quantidade  varchar(20),
	genero  varchar(20),
	categoriaItem  varchar(50),
	fotoItem  varchar(255),
	descricao  varchar(600),
	dataItem varchar(255),
      primary key(idItem)
	);

 create table tb_anuncios(
	idAnuncio int not null auto_increment,
	mensagem  varchar(500),
	anuncio  varchar(500),
	imagemSite  varchar(255),
	desconto  varchar(20),
	dataAnuncio  varchar(255),
      primary key(idAnuncio)
	);

 create table tb_clientes(
	idCliente int not null auto_increment,
	clienteNome  varchar(100),
	clienteEmail  varchar(100),
	clienteSenha  varchar(255),
	dataCliente varchar(255),
      primary key(idCliente)
	);
	
  create table tb_mensagens(
	idMensagem int not null auto_increment,
	nomeUsuario  varchar(100),
	emailUsuario  varchar(100),
	mensagemUsuario  varchar(500),
	dataMensagem varchar(255),
      primary key(idMensagem)
	);

	create table tb_vendas(
	idVenda int not null auto_increment,
	formaPagamento varchar(20),
	cpfCliente varchar(15),
	numeroCartao varchar(255),
	parcelas varchar(20),
	senhaCartao varchar(255),
	valorCompra varchar(20),
	cliente int,
	endereco varchar(500),
	cepcidade varchar(100),
	dataCompra varchar(20),
	foreign key (cliente) references tb_clientes (idCliente),
  	primary key(idVenda)
	);
	create table tb_itensVendas(
	idItemVenda int not null auto_increment,
	item int,
	quantia varchar(15),
	sub_total varchar(20),
	venda int,
	foreign key (item) references tb_itens (idItem),
	foreign key (venda) references tb_vendas (idVenda),
  	primary key(idItemVenda)
	);
	
	create table tb_categorias(
	idCategoria int not null auto_increment,
	categoria varchar(50),
    dataCategoria varchar(255),
  	primary key(idCategoria)
  	);
  		*/