#!/usr/bin/env bash
# Uso: bin/cake server -p 8765  (em outro terminal) e depois  bash tests/e2e/run_e2e.sh
# Teste ponta a ponta do Podoficha via curl (servidor em $BASE).
set -u
cd "$(dirname "$0")"
source lib.sh
# Consulta ao banco de desenvolvimento (ajuste usuário/senha/banco se precisar)
DBQ=${DBQ:-"mysql -N -upodoficha -ppodoficha podoficha_dev"}
PASS=0; FAIL=0
RUN=$(date +%s)
check() { if eval "$2"; then echo "  OK   $1"; PASS=$((PASS+1)); else echo "  FAIL $1"; FAIL=$((FAIL+1)); fi; }
code() { echo "$1" | cut -d' ' -f1; }
loc() { echo "$1" | cut -d' ' -f2; }
PE=/tmp/pf_pe.jpg; [ -f $PE ] || php -r '$i=imagecreatetruecolor(2400,1800); imagefill($i,0,0,imagecolorallocate($i,230,190,170)); imagefilledellipse($i,1200,900,900,1500,imagecolorallocate($i,210,160,140)); imagejpeg($i,"/tmp/pf_pe.jpg",85);'
printf "not an image" > /tmp/pf_fake.jpg
SIG="data:image/png;base64,$(php -r '$i=imagecreatetruecolor(300,100); imagefill($i,0,0,imagecolorallocate($i,255,255,255)); imageline($i,10,50,290,60,imagecolorallocate($i,0,0,0)); ob_start(); imagepng($i); echo base64_encode(ob_get_clean());')"

rm -f "$JAR"
echo "== Login e rotas por perfil"
r=$(get /); check "home mostra login" "[ $(code "$r") = 200 ] && grep -q 'name=\"password\"' /tmp/pf_body.html"
r=$(get /anamnese); check "/anamnese sem login redireciona para /" "[ $(code "$r") = 302 ] && [[ $(loc "$r") == */ ]]"
r=$(get /dashboard); check "/dashboard sem login redireciona" "[ $(code "$r") = 302 ]"
r=$(login podologa@demo.com.br errada); check "senha errada não entra" "[ $(code "$r") = 200 ]"
r=$(login admin@podoficha.com.br 'Admin@2026'); check "admin -> /dashboard" "[[ $(loc "$r") == */dashboard ]]"
r=$(get /anamnese); check "admin não entra em /anamnese" "[ $(code "$r") = 302 ] && [[ $(loc "$r") == */dashboard ]]"

echo "== Admin: consultórios e usuários"
r=$(get /dashboard); check "dashboard com contagens" "grep -q 'Visão geral' /tmp/pf_body.html"
r=$(post /dashboard/consultorios/novo --data-urlencode "name=Clínica Pés Leves $RUN" --data-urlencode "email=leves$RUN@e2e.com"); check "cria consultório" "[ $(code "$r") = 302 ]"
TID=$(echo "$r" | grep -o 'novo/[0-9]*' | grep -o '[0-9]*')
r=$(post /dashboard/usuarios/novo/$TID --data-urlencode "name=Beatriz E2E" --data-urlencode "email=bia$RUN@e2e.com" --data-urlencode "password=senha-e2e-123"); check "cria podóloga no consultório $TID" "[ $(code "$r") = 302 ]"
r=$(post /dashboard/usuarios/novo/$TID --data-urlencode "name=Dup" --data-urlencode "email=bia$RUN@e2e.com" --data-urlencode "password=senha-e2e-123"); check "e-mail duplicado recusado" "[ $(code "$r") = 200 ] && grep -q 'já está em uso' /tmp/pf_body.html"
UID2=$($DBQ -e "select id from users where email='bia$RUN@e2e.com'")
r=$(get /dashboard/consultorios/$TID); check "ver consultório lista a podóloga" "grep -q 'Beatriz E2E' /tmp/pf_body.html"
r=$(FORMPAGE=/dashboard/usuarios/$UID2/senha post /dashboard/usuarios/$UID2/senha -X PUT --data-urlencode "password=nova-senha-456"); check "redefine senha" "[ $(code "$r") = 302 ]"
r=$(get /dashboard/usuarios); check "lista usuários" "grep -q 'bia$RUN@e2e.com' /tmp/pf_body.html"

echo "== Podóloga (demo): clientes"
r=$(login podologa@demo.com.br 'Demo@2026'); check "podóloga -> /anamnese" "[[ $(loc "$r") == */anamnese ]]"
r=$(get /dashboard); check "podóloga não entra em /dashboard" "[ $(code "$r") = 302 ] && [[ $(loc "$r") == */anamnese ]]"
get /anamnese >/dev/null; check "início tem busca e Novo cliente" "grep -q 'Novo cliente' /tmp/pf_body.html && grep -q 'Clientes recentes' /tmp/pf_body.html"
get "/anamnese/clientes?q=maria" >/dev/null; check "busca por nome" "grep -q 'Maria Aparecida' /tmp/pf_body.html"
get "/anamnese/clientes?q=99876" >/dev/null; check "busca por telefone" "grep -q 'José Carlos' /tmp/pf_body.html && ! grep -q 'Maria Aparecida' /tmp/pf_body.html"
r=$(post /anamnese/clientes/novo --data-urlencode "name=" --data-urlencode "cpf=123"); check "validação do cliente" "grep -q 'Informe o nome do cliente' /tmp/pf_body.html && grep -q 'CPF inválido' /tmp/pf_body.html"
r=$(post /anamnese/clientes/novo --data-urlencode "name=Cliente E2E" --data-urlencode "phone=11912345678" --data-urlencode "birth_date=1980-02-03"); check "cria cliente" "[ $(code "$r") = 302 ]"
CID=$(echo "$r" | grep -o 'clientes/[0-9]*' | grep -o '[0-9]*')
r=$(FORMPAGE=/anamnese/clientes/$CID/editar post /anamnese/clientes/$CID/editar -X PUT --data-urlencode "name=Cliente E2E Editado" --data-urlencode "notes=Obs"); check "edita cliente" "[ $(code "$r") = 302 ]"
get /anamnese/clientes/$CID >/dev/null; check "ficha do cliente mostra nome editado" "grep -q 'Cliente E2E Editado' /tmp/pf_body.html"

echo "== Anamnese em etapas"
r=$(FORMPAGE=/anamnese/clientes/$CID post /anamnese/clientes/$CID/nova-ficha); AID=$(echo "$r" | grep -o 'fichas/[0-9]*' | grep -o '[0-9]*'); check "nova ficha -> etapa 1" "[[ $(loc "$r") == */fichas/$AID/etapa/1 ]]"
r=$(FORMPAGE=/anamnese/fichas/$AID/etapa/1 post /anamnese/fichas/$AID/etapa/1 --data-urlencode "queixa_principal=Dor" --data-urlencode "dor=Forte" --data-urlencode "go=next"); check "etapa 1 -> 2" "[[ $(loc "$r") == */etapa/2 ]]"
r=$(FORMPAGE=/anamnese/fichas/$AID/etapa/2 post /anamnese/fichas/$AID/etapa/2 --data-urlencode "diabetes=sim" --data-urlencode "diabetes_detalhe=Tipo 2" --data-urlencode "go=next"); check "etapa 2 -> 3" "[[ $(loc "$r") == */etapa/3 ]]"
r=$(FORMPAGE=/anamnese/fichas/$AID/etapa/3 post /anamnese/fichas/$AID/etapa/3 --data-urlencode "go=back"); check "voltar 3 -> 2" "[[ $(loc "$r") == */etapa/2 ]]"
r=$(FORMPAGE=/anamnese/fichas/$AID/etapa/5 post /anamnese/fichas/$AID/etapa/5 --data-urlencode "unhas=" --data-urlencode "unhas[onicomicose][]=E" --data-urlencode "unhas[onicomicose][]=X" --data-urlencode "go=next"); check "etapa 5 (pés E/D)" "[[ $(loc "$r") == */etapa/6 ]]"
r=$(FORMPAGE=/anamnese/fichas/$AID/etapa/9 post /anamnese/fichas/$AID/etapa/9 --data-urlencode "observacoes=Fim" --data-urlencode "go=finish"); check "concluir ficha" "[[ $(loc "$r") == */fichas/$AID ]]"
check "respostas salvas e higienizadas" "$DBQ -e \"select answers from anamneses where id=$AID and status='concluida'\" | grep -q '\"onicomicose\":\[\"E\"\]'"
get /anamnese/fichas/$AID >/dev/null; check "ficha mostra alerta de diabetes" "grep -q 'Diabetes: Tipo 2' /tmp/pf_body.html"
get /anamnese/fichas/$AID/imprimir >/dev/null; check "versão de impressão" "grep -q 'Ficha de Anamnese' /tmp/pf_body.html && grep -q 'window.print' /tmp/pf_body.html"

echo "== Fotos"
t=$(token /anamnese/clientes/$CID/fotos/nova)
r=$(curl -s -b $JAR -c $JAR -o /tmp/pf_body.html -w "%{http_code} %{redirect_url}" -F "_csrfToken=$t" -F "photos[]=@$PE;type=image/jpeg" -F "foot=direito" "$BASE/anamnese/clientes/$CID/fotos/nova?ficha=$AID"); check "envia foto" "[ $(code "$r") = 302 ]"
PHID=$($DBQ -e "select max(id) from photos where client_id=$CID")
PHFILE=$($DBQ -e "select filename from photos where id=$PHID")
get /anamnese/fotos/$PHID/arquivo >/dev/null; check "foto servida (redimensionada 1600px)" "php -r 'exit(getimagesize(\"/tmp/pf_body.html\")[0]==1600?0:1);'"
r=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/storage/tenant_1/photos/$PHFILE"); check "arquivo não acessível por URL direta ($r)" "[ $r != 200 ]"
t=$(token /anamnese/clientes/$CID/fotos/nova)
curl -s -b $JAR -c $JAR -o /tmp/pf_body.html -F "_csrfToken=$t" -F "photos[]=@/tmp/pf_fake.jpg;type=image/jpeg" "$BASE/anamnese/clientes/$CID/fotos/nova" ; check "arquivo falso recusado" "grep -q 'não é uma foto' /tmp/pf_body.html"

echo "== Atendimentos"
t=$(token /anamnese/clientes/$CID/novo-atendimento)
r=$(curl -s -b $JAR -c $JAR -o /tmp/pf_body.html -w "%{http_code} %{redirect_url}" -F "_csrfToken=$t" -F "date=$(date +%F)" -F "procedures[]=Curativo" -F "procedure_other=Spray" -F "notes=Evoluindo bem" -F "photos[]=@$PE;type=image/jpeg" "$BASE/anamnese/clientes/$CID/novo-atendimento"); check "registra atendimento com foto" "[ $(code "$r") = 302 ]"
APID=$($DBQ -e "select max(id) from appointments where client_id=$CID")
check "procedimentos juntados" "$DBQ -e 'select procedure_name from appointments where id=$APID' | grep -q 'Curativo; Spray'"
check "foto ligada ao atendimento" "[ \$($DBQ -e 'select count(*) from photos where appointment_id=$APID') = 1 ]"
r=$(FORMPAGE=/anamnese/atendimentos/$APID/editar post /anamnese/atendimentos/$APID/editar -X PUT --data-urlencode "date=$(date +%F)" --data-urlencode "procedures[]=Laserterapia" --data-urlencode "notes=Editado"); check "edita atendimento" "[ $(code "$r") = 302 ]"
get /anamnese >/dev/null; check "aparece em 'Atendimentos de hoje'" "grep -q 'Atendimentos de hoje' /tmp/pf_body.html"

echo "== Termo LGPD"
r=$(FORMPAGE=/anamnese/clientes/$CID/termo post /anamnese/clientes/$CID/termo --data-urlencode "signer_name=Cliente E2E" --data-urlencode "signature=$SIG"); check "sem 'concordo' não assina" "[ $(code "$r") = 200 ] && grep -q 'Li e concordo' /tmp/pf_body.html"
r=$(FORMPAGE=/anamnese/clientes/$CID/termo post /anamnese/clientes/$CID/termo --data-urlencode "signer_name=Cliente E2E" --data-urlencode "agree=1" --data-urlencode "signature=data:image/png;base64,AAAA"); check "assinatura inválida recusada" "grep -q 'Assinatura inválida' /tmp/pf_body.html"
r=$(FORMPAGE=/anamnese/clientes/$CID/termo post /anamnese/clientes/$CID/termo --data-urlencode "signer_name=Cliente E2E" --data-urlencode "agree=1" --data-urlencode "signature=$SIG"); check "termo assinado" "[ $(code "$r") = 302 ]"
COID=$($DBQ -e "select max(id) from consents where client_id=$CID")
check "termo com data/hora, hash e IP" "$DBQ -e 'select signed_at, signature_hash, ip from consents where id=$COID' | grep -qE '[0-9]{4}-.*[a-f0-9]{64}'"
get /anamnese/termos/$COID >/dev/null; check "ver termo" "grep -q 'TERMO DE CONSENTIMENTO' /tmp/pf_body.html"
get /anamnese/termos/$COID/assinatura >/dev/null; check "imagem da assinatura" "file /tmp/pf_body.html | grep -q PNG"

echo "== CSRF"
r=$(curl -s -b $JAR -c $JAR -o /dev/null -w "%{http_code}" --data "name=Sem token" "$BASE/anamnese/clientes/novo"); check "POST sem token CSRF bloqueado ($r)" "[ $r = 403 ]"

echo "== Isolamento entre consultórios (via HTTP)"
r=$(login bia$RUN@e2e.com 'nova-senha-456'); check "podóloga do outro consultório entra" "[[ $(loc "$r") == */anamnese ]]"
get /anamnese/clientes >/dev/null; check "não vê clientes do demo" "! grep -q 'Maria Aparecida' /tmp/pf_body.html && ! grep -q 'Cliente E2E' /tmp/pf_body.html"
get "/anamnese/clientes?q=Maria" >/dev/null; check "busca não vaza" "! grep -q 'Maria Aparecida' /tmp/pf_body.html"
for u in /anamnese/clientes/$CID /anamnese/clientes/$CID/editar /anamnese/fichas/$AID /anamnese/fichas/$AID/etapa/1 /anamnese/fichas/$AID/imprimir /anamnese/fotos/$PHID /anamnese/fotos/$PHID/arquivo /anamnese/termos/$COID /anamnese/termos/$COID/assinatura /anamnese/atendimentos/$APID/editar /anamnese/clientes/$CID/novo-atendimento /anamnese/clientes/$CID/termo; do
  r=$(get $u); check "404 em $u" "[ $(code "$r") = 404 ]"
done
r=$(FORMPAGE=/anamnese/clientes post /anamnese/clientes/$CID/apagar); check "não apaga cliente alheio" "[ $(code "$r") = 404 ] && [ \$($DBQ -e 'select count(*) from clients where id=$CID') = 1 ]"
r=$(FORMPAGE=/anamnese/clientes post /anamnese/clientes/$CID/nova-ficha); check "não cria ficha p/ cliente alheio" "[ $(code "$r") = 404 ]"

echo "== Desativar acesso"
login admin@podoficha.com.br 'Admin@2026' >/dev/null
r=$(FORMPAGE=/dashboard/consultorios/$TID post /dashboard/consultorios/$TID/ativar); check "desativa consultório" "[ $(code "$r") = 302 ]"
r=$(login bia$RUN@e2e.com 'nova-senha-456'); check "podóloga de consultório inativo não entra" "[ $(code "$r") = 200 ]"
login admin@podoficha.com.br 'Admin@2026' >/dev/null
FORMPAGE=/dashboard/consultorios/$TID post /dashboard/consultorios/$TID/ativar >/dev/null
FORMPAGE=/dashboard/consultorios/$TID post /dashboard/usuarios/$UID2/ativar >/dev/null
r=$(login bia$RUN@e2e.com 'nova-senha-456'); check "usuária desativada não entra" "[ $(code "$r") = 200 ]"

echo "== Limpeza"
login podologa@demo.com.br 'Demo@2026' >/dev/null
r=$(FORMPAGE=/anamnese/fotos/$PHID post /anamnese/fotos/$PHID/apagar); check "apaga foto (e arquivo)" "[ $(code "$r") = 302 ] && [ ! -f ../../storage/tenant_1/photos/$PHFILE ]"
r=$(FORMPAGE=/anamnese/clientes/$CID/editar post /anamnese/clientes/$CID/apagar); check "apaga cliente e dados" "[ $(code "$r") = 302 ] && [ \$($DBQ -e 'select count(*) from anamneses where client_id=$CID') = 0 ]"
r=$(get /sair); check "logout" "[[ $(loc "$r") == */ ]]"
r=$(get /anamnese); check "após sair, /anamnese pede login" "[ $(code "$r") = 302 ]"

echo
echo "RESULTADO: $PASS ok, $FAIL falhas"
[ $FAIL -eq 0 ]
