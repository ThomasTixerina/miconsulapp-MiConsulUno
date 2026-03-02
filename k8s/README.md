# Kubernetes (Minimo) - Hosting Gratis y Facil

Esta carpeta trae manifiestos Kubernetes minimos para levantar:

- MiConsulUno (PHP/Apache)
- MySQL
- n8n
- Postgres (metadata de n8n)
- Redis (colas/cache)

En hosting gratis real, lo mas comun es que NO te den LoadBalancer ni IP publica. Por eso la forma mas simple es:

- Exponer solo n8n con un tunel (Cloudflare Tunnel) o Ingress del proveedor
- Mantener MySQL/Postgres/Redis internos

## Opciones de hosting gratis

1) Kubernetes local (aprendizaje / demo)
- k3d o kind en tu PC
- Bueno para probar los manifests

2) Kubernetes gratis (si esta disponible en tu region/cuenta)
- Oracle Cloud Always Free (1 VM) + k3s (no es "Kubernetes administrado", pero es gratis y funciona)

Si quieres "100% gratis administrado" tipo GKE/EKS/AKS, casi siempre es por tiempo limitado (trial) o con restricciones.

## Requisitos

- kubectl
- Un cluster (k3d, kind, k3s, o el de tu proveedor)

## Setup rapido (k3d en tu PC)

```bash
k3d cluster create miconsul --agents 1 --servers 1
kubectl create namespace miconsul
kubectl -n miconsul apply -f k8s/base
```

Ver estado:

```bash
kubectl -n miconsul get pods,svc
```

## Acceso local (port-forward)

```bash
kubectl -n miconsul port-forward svc/miconsul-app 8000:80
kubectl -n miconsul port-forward svc/n8n 5678:5678
```

## Exponer a internet gratis (Cloudflare Tunnel)

Necesitas un token de Cloudflare Tunnel.

1. Crea el secreto con el token:

```bash
kubectl -n miconsul create secret generic cloudflared-token \
  --from-literal=TUNNEL_TOKEN="TU_TOKEN_AQUI"
```

2. Aplica el manifiesto del tunel:

```bash
kubectl -n miconsul apply -f k8s/tunnel/cloudflared.yaml
kubectl -n miconsul logs -f deploy/cloudflared
```

Importante:
- Ajusta en n8n `WEBHOOK_URL` y `N8N_EDITOR_BASE_URL` al dominio publico.

Nota:
- Este deployment solo levanta el cliente del tunel. La ruta (hostname->servicio) se define del lado de Cloudflare (Public Hostname) apuntando a `http://n8n:5678` (y/o `http://miconsul-app:80` si decides exponerlo).

## Datos persistentes

Los manifests usan PVC. En clusters sin StorageClass, tendras que:

- Cambiar a `emptyDir` (pierdes datos al reiniciar) para demo, o
- Instalar un provisioner (ej: local-path-provisioner en k3s/k3d)
